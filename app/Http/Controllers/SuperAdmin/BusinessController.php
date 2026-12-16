<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Business;
use App\Models\BusinessProfile;
use App\Models\Contact;
use App\Models\LeadScore;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    public function index(Request $request)
    {
        $query = Business::withCount(['contacts', 'campaigns', 'users'])
            ->with('profile');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('industry', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $businesses = $query->latest()->paginate(15)->withQueryString();

        return view('superadmin.businesses.index', compact('businesses'));
    }

    public function create()
    {
        return view('superadmin.businesses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Business details
            'name' => 'required|string|max:255',
            'website' => 'nullable|string|max:255',
            'business_type' => 'nullable|string|max:100',
            'industry' => 'nullable|string|max:100',
            'business_category' => 'nullable|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'products_services' => 'nullable|string',
            'target_audience' => 'nullable|string',
            'ideal_customer_profile' => 'nullable|string',
            'target_industries' => 'nullable|string', // comma-separated or json
            'target_company_size' => 'nullable|string',
            'target_countries' => 'nullable|string',

            // Admin account
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email|max:255',
            'admin_phone' => 'nullable|string|max:50',
            'admin_password' => 'required|string|min:8',
        ]);

        DB::beginTransaction();
        try {
            // Create Business
            $business = Business::create([
                'uuid' => (string) Str::uuid(),
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
                'website' => $validated['website'] ?? null,
                'business_type' => $validated['business_type'] ?? null,
                'industry' => $validated['industry'] ?? null,
                'business_category' => $validated['business_category'] ?? null,
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'status' => 'active',
            ]);

            // Parse arrays
            $targetIndustries = !empty($validated['target_industries']) ? array_map('trim', explode(',', $validated['target_industries'])) : [];
            $targetSizes = !empty($validated['target_company_size']) ? array_map('trim', explode(',', $validated['target_company_size'])) : [];
            $targetCountries = !empty($validated['target_countries']) ? array_map('trim', explode(',', $validated['target_countries'])) : [];

            // Create Business Profile
            BusinessProfile::create([
                'business_id' => $business->id,
                'business_type' => $validated['business_type'] ?? null,
                'industry' => $validated['industry'] ?? null,
                'category' => $validated['business_category'] ?? null,
                'description' => $validated['description'] ?? null,
                'products_services' => $validated['products_services'] ?? null,
                'target_audience' => $validated['target_audience'] ?? null,
                'ideal_customer_profile' => $validated['ideal_customer_profile'] ?? null,
                'target_industries' => $targetIndustries,
                'target_company_size' => $targetSizes,
                'target_countries' => $targetCountries,
            ]);

            // Create Business Admin User
            $adminUser = User::create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'phone' => $validated['admin_phone'] ?? null,
                'role' => 'business_admin',
                'business_id' => $business->id,
                'status' => 'active',
                'first_login_completed' => !empty($validated['description']),
                'password' => Hash::make($validated['admin_password']),
            ]);

            ActivityLog::log(
                "Super Admin registered new business: {$business->name}",
                Business::class,
                $business->id,
                ['admin_email' => $adminUser->email],
                $business->id
            );

            DB::commit();

            return redirect()->route('superadmin.businesses.show', $business->id)
                ->with('success', "Business '{$business->name}' and Business Admin account '{$adminUser->email}' created successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Failed to create business: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $business = Business::with(['profile', 'admins', 'campaigns'])->withCount(['contacts', 'leadScores', 'emailLogs'])->findOrFail($id);

        $hotLeads = LeadScore::where('business_id', $business->id)->where('category', 'Hot')->where('is_latest', true)->count();
        $warmLeads = LeadScore::where('business_id', $business->id)->where('category', 'Warm')->where('is_latest', true)->count();
        $mediumLeads = LeadScore::where('business_id', $business->id)->where('category', 'Medium')->where('is_latest', true)->count();
        $lowLeads = LeadScore::where('business_id', $business->id)->where('category', 'Low')->where('is_latest', true)->count();

        return view('superadmin.businesses.show', compact('business', 'hotLeads', 'warmLeads', 'mediumLeads', 'lowLeads'));
    }

    public function edit($id)
    {
        $business = Business::with('profile')->findOrFail($id);
        return view('superadmin.businesses.edit', compact('business'));
    }

    public function update(Request $request, $id)
    {
        $business = Business::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website' => 'nullable|string|max:255',
            'business_type' => 'nullable|string|max:100',
            'industry' => 'nullable|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended',
            'description' => 'nullable|string',
            'products_services' => 'nullable|string',
            'target_audience' => 'nullable|string',
            'ideal_customer_profile' => 'nullable|string',
            'target_industries' => 'nullable|string',
            'target_company_size' => 'nullable|string',
            'target_countries' => 'nullable|string',
        ]);

        $business->update([
            'name' => $validated['name'],
            'website' => $validated['website'] ?? null,
            'business_type' => $validated['business_type'] ?? null,
            'industry' => $validated['industry'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
        ]);

        $targetIndustries = !empty($validated['target_industries']) ? array_map('trim', explode(',', $validated['target_industries'])) : [];
        $targetSizes = !empty($validated['target_company_size']) ? array_map('trim', explode(',', $validated['target_company_size'])) : [];
        $targetCountries = !empty($validated['target_countries']) ? array_map('trim', explode(',', $validated['target_countries'])) : [];

        $business->profile()->updateOrCreate(
            ['business_id' => $business->id],
            [
                'business_type' => $validated['business_type'] ?? null,
                'industry' => $validated['industry'] ?? null,
                'description' => $validated['description'] ?? null,
                'products_services' => $validated['products_services'] ?? null,
                'target_audience' => $validated['target_audience'] ?? null,
                'ideal_customer_profile' => $validated['ideal_customer_profile'] ?? null,
                'target_industries' => $targetIndustries,
                'target_company_size' => $targetSizes,
                'target_countries' => $targetCountries,
            ]
        );

        ActivityLog::log("Updated business: {$business->name}", Business::class, $business->id);

        return redirect()->route('superadmin.businesses.show', $business->id)->with('success', 'Business profile updated successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:active,inactive,suspended']);
        $business = Business::findOrFail($id);
        $business->update(['status' => $request->status]);

        ActivityLog::log("Changed business status of {$business->name} to {$request->status}", Business::class, $business->id);

        return back()->with('success', "Business status updated to {$request->status}.");
    }

    public function destroy($id)
    {
        $business = Business::findOrFail($id);
        $name = $business->name;
        $business->delete();

        ActivityLog::log("Deleted business: {$name}", Business::class, $id);

        return redirect()->route('superadmin.businesses.index')->with('success', "Business '{$name}' has been deleted.");
    }

    public function createAdmin(Request $request, $id)
    {
        $business = Business::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'phone' => 'nullable|string|max:50',
            'role' => 'nullable|in:business_admin,business_viewer',
            'password' => 'required|string|min:8',
        ]);

        $role = $validated['role'] ?? 'business_admin';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $role,
            'business_id' => $business->id,
            'status' => 'active',
            'first_login_completed' => true,
            'password' => Hash::make($validated['password']),
        ]);

        $roleLabel = $role === 'business_viewer' ? 'Business Viewer (Read-Only)' : 'Business Admin';
        ActivityLog::log("Created new {$roleLabel} '{$user->email}' for {$business->name}", User::class, $user->id, null, $business->id);

        return back()->with('success', "New {$roleLabel} '{$user->name}' created for {$business->name}.");
    }
}
