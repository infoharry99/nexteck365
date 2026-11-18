<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BusinessProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $business = Auth::user()->business;
        $profile = $business->profile ?? new BusinessProfile(['business_id' => $business->id]);

        return view('business.profile.edit', compact('business', 'profile'));
    }

    public function update(Request $request)
    {
        $business = Auth::user()->business;

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'website' => 'nullable|string|max:255',
            'business_type' => 'nullable|string|max:100',
            'industry' => 'required|string|max:100',
            'category' => 'nullable|string|max:100',
            'description' => 'required|string',
            'products_services' => 'required|string',
            'target_audience' => 'required|string',
            'ideal_customer_profile' => 'required|string',
            'target_industries' => 'nullable|string',
            'target_company_size' => 'nullable|string',
            'target_countries' => 'nullable|string',
            'target_locations' => 'nullable|string',
        ]);

        $business->update([
            'name' => $validated['business_name'],
            'website' => $validated['website'] ?? null,
            'business_type' => $validated['business_type'] ?? null,
            'industry' => $validated['industry'],
            'business_category' => $validated['category'] ?? null,
        ]);

        $targetIndustries = !empty($validated['target_industries']) ? array_map('trim', explode(',', $validated['target_industries'])) : [];
        $targetSizes = !empty($validated['target_company_size']) ? array_map('trim', explode(',', $validated['target_company_size'])) : [];
        $targetCountries = !empty($validated['target_countries']) ? array_map('trim', explode(',', $validated['target_countries'])) : [];
        $targetLocations = !empty($validated['target_locations']) ? array_map('trim', explode(',', $validated['target_locations'])) : [];

        $business->profile()->updateOrCreate(
            ['business_id' => $business->id],
            [
                'business_type' => $validated['business_type'] ?? null,
                'industry' => $validated['industry'],
                'category' => $validated['category'] ?? null,
                'description' => $validated['description'],
                'products_services' => $validated['products_services'],
                'target_audience' => $validated['target_audience'],
                'ideal_customer_profile' => $validated['ideal_customer_profile'],
                'target_industries' => $targetIndustries,
                'target_company_size' => $targetSizes,
                'target_countries' => $targetCountries,
                'target_locations' => $targetLocations,
            ]
        );

        $user = Auth::user();
        if (!$user->first_login_completed) {
            $user->update(['first_login_completed' => true]);
        }

        ActivityLog::log("Updated business profile for {$business->name}");

        return redirect()->route('business.dashboard')->with('success', 'Business profile saved successfully. AI Lead Scoring is now active!');
    }
}
