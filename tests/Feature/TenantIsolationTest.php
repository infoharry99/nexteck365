<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_super_admin_can_access_super_admin_dashboard(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();

        $response = $this->actingAs($superAdmin)->get(route('superadmin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Global Platform Dashboard');
    }

    public function test_business_admin_cannot_access_super_admin_dashboard(): void
    {
        $bizAdmin = User::where('role', 'business_admin')->first();

        $response = $this->actingAs($bizAdmin)->get(route('superadmin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_business_admin_cannot_access_other_business_contacts(): void
    {
        $biz1 = Business::where('name', 'CloudSphere Solutions')->first();
        $biz2 = Business::where('name', 'Apex B2B Growth Engine')->first();

        $admin1 = User::where('business_id', $biz1->id)->first();

        // Create contact specifically for Business 2
        $contactBiz2 = Contact::create([
            'business_id' => $biz2->id,
            'name' => 'Secret Apex Prospect',
            'email' => 'secret.apex@prospect.com',
            'company_name' => 'Target Alpha',
            'status' => 'lead',
        ]);

        // Attempt to access Business 2 contact as Admin 1
        $response = $this->actingAs($admin1)->get(route('business.contacts.show', $contactBiz2->id));

        // Must fail with 404 because global scope restricts query strictly to biz1
        $response->assertStatus(404);
    }

    public function test_business_admin_only_sees_own_contacts_in_database_listing(): void
    {
        $biz1 = Business::where('name', 'CloudSphere Solutions')->first();
        $biz2 = Business::where('name', 'Apex B2B Growth Engine')->first();

        $admin1 = User::where('business_id', $biz1->id)->first();

        $contactBiz2 = Contact::create([
            'business_id' => $biz2->id,
            'name' => 'Isolated Apex Lead',
            'email' => 'isolated.apex@prospect.com',
            'company_name' => 'Apex Unique Company',
            'status' => 'lead',
        ]);

        $response = $this->actingAs($admin1)->get(route('business.contacts.index'));
        $response->assertStatus(200);
        $response->assertDontSee('Isolated Apex Lead');
        $response->assertDontSee('Apex Unique Company');
    }
}
