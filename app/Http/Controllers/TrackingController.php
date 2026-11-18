<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\EmailEvent;
use App\Models\EmailLog;
use App\Models\SuppressionList;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Handle open tracking pixel.
     */
    public function pixel(Request $request, string $token)
    {
        // Strip .png extension if present
        $cleanToken = str_replace('.png', '', $token);

        $log = EmailLog::where('tracking_token', $cleanToken)->first();

        if ($log) {
            if (!$log->opened_at) {
                $log->update(['opened_at' => now()]);
            }

            EmailEvent::create([
                'email_log_id' => $log->id,
                'event_type' => 'open',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'payload' => ['referrer' => $request->header('referer')],
                'created_at' => now(),
            ]);
        }

        // Return 1x1 transparent GIF
        $gif = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        return response($gif, 200, [
            'Content-Type' => 'image/gif',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Handle click tracking and redirection.
     */
    public function click(Request $request, string $token)
    {
        $log = EmailLog::where('tracking_token', $token)->first();
        $targetUrl = $request->query('url');

        if ($log) {
            if (!$log->clicked_at) {
                $log->update(['clicked_at' => now()]);
            }

            EmailEvent::create([
                'email_log_id' => $log->id,
                'event_type' => 'click',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'payload' => ['target_url' => $targetUrl],
                'created_at' => now(),
            ]);
        }

        if (empty($targetUrl) || !filter_var($targetUrl, FILTER_VALIDATE_URL)) {
            return redirect('/');
        }

        return redirect()->away($targetUrl);
    }

    /**
     * Handle unsubscribe page and processing.
     */
    public function unsubscribe(Request $request, string $token)
    {
        $log = EmailLog::where('tracking_token', $token)->with('contact')->first();

        if (!$log || !$log->contact) {
            return view('tracking.unsubscribed', [
                'success' => false,
                'message' => 'Invalid or expired unsubscribe link.',
            ]);
        }

        $contact = $log->contact;

        // Set status
        $contact->update(['status' => 'unsubscribed']);

        // Add to suppression list
        SuppressionList::firstOrCreate([
            'business_id' => $log->business_id,
            'email' => $contact->email,
        ], [
            'reason' => 'unsubscribe',
        ]);

        EmailEvent::create([
            'email_log_id' => $log->id,
            'event_type' => 'unsubscribe',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return view('tracking.unsubscribed', [
            'success' => true,
            'email' => $contact->email,
            'company' => $contact->business->name ?? 'Our Company',
        ]);
    }
}
