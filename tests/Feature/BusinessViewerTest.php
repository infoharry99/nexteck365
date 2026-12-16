<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BusinessViewerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_business_viewer_can_view_pages_but_cannot_modify_anything(): void
    {
        $business = Business::first();
        $contact = Contact::where('business_id', $business->id)->first();

        $viewer = User::create([
            'name' => 'Read Only Viewer',
            'email' => 'readonly_test@example.com',
            'role' => 'business_viewer',
            'business_id' => $business->id,
            'status' => 'active',
            'first_login_completed' => true,
            'password' => Hash::make('password123'),
        ]);

        // Can view dashboards and listings
        $this->actingAs($viewer)->get(route('business.dashboard'))->assertStatus(200)->assertSee('Read-Only Viewer Mode');
        $this->actingAs($viewer)->get(route('business.contacts.index'))->assertStatus(200);
        $this->actingAs($viewer)->get(route('business.campaigns.index'))->assertStatus(200);
        $this->actingAs($viewer)->get(route('business.blogs.index'))->assertStatus(200);
        $this->actingAs($viewer)->get(route('business.social-posts.index'))->assertStatus(200);
        $this->actingAs($viewer)->get(route('business.reports.index'))->assertStatus(200);

        // Cannot open create/edit forms
        $this->actingAs($viewer)->get(route('business.contacts.create'))->assertStatus(403);
        $this->actingAs($viewer)->get(route('business.contacts.edit', $contact->id))->assertStatus(403);

        // Cannot perform any write operations (POST, PUT, PATCH, DELETE)
        $this->actingAs($viewer)->post(route('business.contacts.store'), [
            'name' => 'Blocked Contact',
            'email' => 'blocked@example.com',
            'status' => 'lead',
        ])->assertStatus(403);

        $this->actingAs($viewer)->delete(route('business.contacts.destroy', $contact->id))->assertStatus(403);

        $this->actingAs($viewer)->post(route('business.profile.update'), [
            'description' => 'Should not update',
        ])->assertStatus(403);

        // Cannot access Super Admin
        $this->actingAs($viewer)->get(route('superadmin.dashboard'))->assertStatus(403);
    }

    public function test_super_admin_can_create_business_viewer_account(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();
        $business = Business::first();

        $response = $this->actingAs($superAdmin)->post(route('superadmin.businesses.admins.create', $business->id), [
            'name' => 'Observer User',
            'email' => 'observer_' . uniqid() . '@example.com',
            'role' => 'business_viewer',
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'name' => 'Observer User',
            'role' => 'business_viewer',
            'business_id' => $business->id,
        ]);
    }
}
