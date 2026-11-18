<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\EmailAccount;
use App\Models\EmailEvent;
use App\Models\EmailLog;
use App\Models\SuppressionList;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Bridge\Amazon\Transport\SesTransportFactory;
use Symfony\Component\Mailer\Bridge\Sendgrid\Transport\SendgridTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class EmailSendingService
{
    /**
     * Send email to a contact via configured email account.
     */
    public function sendEmail(
        EmailAccount $account,
        Contact $contact,
        string $subject,
        string $body,
        ?int $campaignId = null,
        ?int $campaignContactId = null,
        int $stepNumber = 1
    ): array {
        // 1. Check suppression list
        $isSuppressed = SuppressionList::where(function ($q) use ($account) {
            $q->where('business_id', $account->business_id)->orWhereNull('business_id');
        })->where('email', strtolower($contact->email))->exists();

        if ($isSuppressed) {
            return [
                'success' => false,
                'status' => 'suppressed',
                'message' => 'Recipient is on the suppression/unsubscribe list.',
            ];
        }

        // 2. Check sending account limits
        $dailyLimit = $account->warmup_enabled ? min($account->daily_limit, $account->warmup_daily_limit) : $account->daily_limit;
        if ($account->sent_today >= $dailyLimit) {
            return [
                'success' => false,
                'status' => 'limit_reached',
                'message' => "Daily limit reached for account {$account->name} ({$account->sent_today}/{$dailyLimit}).",
            ];
        }

        if ($account->sent_this_hour >= $account->hourly_limit) {
            return [
                'success' => false,
                'status' => 'limit_reached',
                'message' => "Hourly limit reached for account {$account->name} ({$account->sent_this_hour}/{$account->hourly_limit}).",
            ];
        }

        // 3. Generate unique tracking token
        $trackingToken = (string) Str::uuid();

        // 4. Inject personalization tokens
        $personalizedBody = $this->replaceTokens($body, $contact, $account, $trackingToken);
        $personalizedSubject = $this->replaceTokens($subject, $contact, $account, $trackingToken);

        // 5. Inject open tracking pixel and click tracking links
        $trackedBody = $this->injectTracking($personalizedBody, $trackingToken);

        // 6. Create EmailLog entry
        $emailLog = EmailLog::create([
            'business_id' => $account->business_id,
            'campaign_id' => $campaignId,
            'campaign_contact_id' => $campaignContactId,
            'contact_id' => $contact->id,
            'email_account_id' => $account->id,
            'step_number' => $stepNumber,
            'tracking_token' => $trackingToken,
            'recipient_email' => $contact->email,
            'subject' => $personalizedSubject,
            'body' => $trackedBody,
            'status' => 'queued',
        ]);

        try {
            // Send email
            $this->dispatchEmail($account, $contact->email, $contact->name, $personalizedSubject, $trackedBody);

            $emailLog->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            // Increment sending counters
            $account->increment('sent_today');
            $account->increment('sent_this_hour');

            return [
                'success' => true,
                'log_id' => $emailLog->id,
                'status' => 'sent',
            ];
        } catch (\Exception $e) {
            Log::error("Failed to send email to {$contact->email}: " . $e->getMessage());
            $emailLog->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'log_id' => $emailLog->id,
                'status' => 'failed',
                'message' => $e->getMessage(),
            ];
        }
    }

    protected function replaceTokens(string $content, Contact $contact, EmailAccount $account, string $token): string
    {
        $firstName = explode(' ', $contact->name)[0] ?? 'there';
        $unsubscribeUrl = url("/tracking/unsubscribe/{$token}");

        $replacements = [
            '{first_name}' => e($firstName),
            '{name}' => e($contact->name),
            '{company}' => e($contact->company_name ?? 'your company'),
            '{job_title}' => e($contact->job_title ?? ''),
            '{industry}' => e($contact->industry ?? ''),
            '{website}' => e($contact->website ?? ''),
            '{sender_name}' => e($account->sending_name),
            '{sender_email}' => e($account->sending_email),
            '{unsubscribe_url}' => $unsubscribeUrl,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    protected function injectTracking(string $html, string $token): string
    {
        $pixelUrl = url("/tracking/pixel/{$token}.png");
        $pixelTag = "<img src=\"{$pixelUrl}\" width=\"1\" height=\"1\" alt=\"\" style=\"display:none;\" />";

        // Rewrite links for click tracking
        $pattern = '/<a\s+(?:[^>]*?\s+)?href=(["\'])(https?:\/\/[^"\']+)\1/i';
        $html = preg_replace_callback($pattern, function ($matches) use ($token) {
            $originalUrl = $matches[2];
            $redirectUrl = url("/tracking/click/{$token}?url=" . urlencode($originalUrl));
            return str_replace($originalUrl, $redirectUrl, $matches[0]);
        }, $html);

        return $html . "\n" . $pixelTag;
    }

    protected function dispatchEmail(EmailAccount $account, string $toEmail, string $toName, string $subject, string $html): void
    {
        // If system is in local mailer log mode and SMTP password isn't set, record to log
        if (config('mail.default') === 'log' || empty($account->smtp_host)) {
            Log::info("[CRM EMAIL DISPATCHED] To: {$toName} <{$toEmail}> | Account: {$account->name} | Subject: {$subject}");
            return;
        }

        // Dynamic SMTP configuration
        $password = $account->getDecryptedPassword();

        config([
            'mail.mailers.dynamic_smtp' => [
                'transport' => 'smtp',
                'host' => $account->smtp_host,
                'port' => $account->smtp_port ?? 587,
                'encryption' => $account->encryption === 'none' ? null : $account->encryption,
                'username' => $account->smtp_username,
                'password' => $password,
                'timeout' => 15,
            ],
            'mail.from.address' => $account->sending_email,
            'mail.from.name' => $account->sending_name,
        ]);

        Mail::mailer('dynamic_smtp')->html($html, function ($message) use ($account, $toEmail, $toName, $subject) {
            $message->to($toEmail, $toName)
                ->from($account->sending_email, $account->sending_name)
                ->subject($subject);
        });
    }
}
