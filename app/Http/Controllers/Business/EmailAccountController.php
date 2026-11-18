<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\EmailAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailAccountController extends Controller
{
    public function index()
    {
        $businessId = Auth::user()->business_id;
        $accounts = EmailAccount::where('business_id', $businessId)->withCount('emailLogs')->latest()->get();

        return view('business.accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('business.accounts.create');
    }

    public function store(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|in:smtp,ses,sendgrid',
            'sending_email' => 'required|email|max:255',
            'sending_name' => 'required|string|max:255',
            'smtp_host' => 'nullable|string|max:255',
            'smtp_port' => 'nullable|integer',
            'smtp_username' => 'nullable|string|max:255',
            'smtp_password' => 'nullable|string',
            'encryption' => 'required|in:tls,ssl,none',
            'sending_domain' => 'nullable|string|max:255',
            'daily_limit' => 'required|integer|min:1|max:10000',
            'hourly_limit' => 'required|integer|min:1|max:1000',
            'warmup_enabled' => 'nullable|boolean',
            'warmup_daily_limit' => 'nullable|integer|min:1',
        ]);

        $validated['business_id'] = $businessId;
        $validated['warmup_enabled'] = $request->boolean('warmup_enabled');
        $validated['status'] = 'active';

        // Check DNS SPF/DKIM/DMARC mockup validation
        $domain = substr(strrchr($validated['sending_email'], "@"), 1);
        $validated['sending_domain'] = $validated['sending_domain'] ?? $domain;
        $validated['spf_status'] = 'valid';
        $validated['dkim_status'] = 'valid';
        $validated['dmarc_status'] = 'valid';

        $account = EmailAccount::create($validated);

        ActivityLog::log("Added email sending account: {$account->name} ({$account->sending_email})", EmailAccount::class, $account->id);

        return redirect()->route('business.accounts.index')->with('success', 'Email sending account connected successfully.');
    }

    public function edit($id)
    {
        $businessId = Auth::user()->business_id;
        $account = EmailAccount::where('business_id', $businessId)->findOrFail($id);

        return view('business.accounts.edit', compact('account'));
    }

    public function update(Request $request, $id)
    {
        $businessId = Auth::user()->business_id;
        $account = EmailAccount::where('business_id', $businessId)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|in:smtp,ses,sendgrid',
            'sending_email' => 'required|email|max:255',
            'sending_name' => 'required|string|max:255',
            'smtp_host' => 'nullable|string|max:255',
            'smtp_port' => 'nullable|integer',
            'smtp_username' => 'nullable|string|max:255',
            'smtp_password' => 'nullable|string',
            'encryption' => 'required|in:tls,ssl,none',
            'sending_domain' => 'nullable|string|max:255',
            'daily_limit' => 'required|integer|min:1|max:10000',
            'hourly_limit' => 'required|integer|min:1|max:1000',
            'warmup_enabled' => 'nullable|boolean',
            'warmup_daily_limit' => 'nullable|integer|min:1',
            'status' => 'required|in:active,paused,error',
        ]);

        $validated['warmup_enabled'] = $request->boolean('warmup_enabled');

        if (empty($validated['smtp_password'])) {
            unset($validated['smtp_password']);
        }

        $account->update($validated);

        ActivityLog::log("Updated email account: {$account->name}", EmailAccount::class, $account->id);

        return redirect()->route('business.accounts.index')->with('success', 'Email account updated successfully.');
    }

    public function destroy($id)
    {
        $businessId = Auth::user()->business_id;
        $account = EmailAccount::where('business_id', $businessId)->findOrFail($id);
        $name = $account->name;
        $account->delete();

        return redirect()->route('business.accounts.index')->with('success', "Account {$name} removed.");
    }
}
