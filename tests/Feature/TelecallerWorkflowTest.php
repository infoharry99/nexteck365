<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Contact;
use App\Models\ContactCallAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TelecallerWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_creates_telecaller_assigns_daily_contacts_and_telecaller_updates_status_and_remark(): void
    {
        $business = Business::first();
        $admin = User::where('business_id', $business->id)->where('role', 'business_admin')->first();
        $contact = Contact::where('business_id', $business->id)->first();
        $contact->update(['phone' => '+91-9876543210']);

        // 1. Admin creates telecaller account
        $email = 'tc_' . uniqid() . '@example.com';
        $this->actingAs($admin)->post(route('business.telecallers.store'), [
            'name' => 'Amit Telecaller',
            'email' => $email,
            'phone' => '+91-9999999999',
            'password' => 'secret123',
        ])->assertRedirect();

        $telecaller = User::where('email', $email)->first();
        $this->assertNotNull($telecaller);
        $this->assertEquals('telecaller', $telecaller->role);
        $this->assertEquals($business->id, $telecaller->business_id);

        // 2. Admin assigns contact to telecaller for today
        $today = now()->toDateString();
        $this->actingAs($admin)->post(route('business.telecallers.assign'), [
            'telecaller_id' => $telecaller->id,
            'assigned_date' => $today,
            'contact_ids' => [$contact->id],
        ])->assertRedirect();

        $assignment = ContactCallAssignment::where('telecaller_id', $telecaller->id)
            ->where('contact_id', $contact->id)
            ->whereDate('assigned_date', $today)
            ->first();

        $this->assertNotNull($assignment);
        $this->assertEquals('pending', $assignment->call_status);

        // 3. Telecaller cannot access Business Admin routes
        $this->actingAs($telecaller)->get(route('business.dashboard'))->assertStatus(403);

        // 4. Telecaller views daily queue and sees contact + phone
        $this->actingAs($telecaller)->get(route('telecaller.dashboard'))
            ->assertStatus(200)
            ->assertSee($contact->name)
            ->assertSee('+91-9876543210');

        // 5. Telecaller updates call status and remark
        $this->actingAs($telecaller)->patch(route('telecaller.assignments.update', $assignment->id), [
            'call_status' => 'interested',
            'remark' => 'Client requested demo tomorrow at 3 PM',
        ])->assertRedirect();

        $assignment->refresh();
        $this->assertEquals('interested', $assignment->call_status);
        $this->assertEquals('Client requested demo tomorrow at 3 PM', $assignment->remark);
        $this->assertNotNull($assignment->called_at);

        // 6. Admin & Read-Only Viewer can see call status, remark, and call counts
        $this->actingAs($admin)->get(route('business.telecallers.index'))
            ->assertStatus(200)
            ->assertSee('Amit Telecaller')
            ->assertSee('Interested')
            ->assertSee('Client requested demo tomorrow at 3 PM');

        $this->actingAs($admin)->get(route('business.contacts.index'))
            ->assertStatus(200)
            ->assertSee('Interested')
            ->assertSee('Amit Telecaller');

        $viewer = User::create([
            'name' => 'Viewer User',
            'email' => 'viewer_' . uniqid() . '@example.com',
            'role' => 'business_viewer',
            'business_id' => $business->id,
            'status' => 'active',
            'first_login_completed' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($viewer)->get(route('business.telecallers.index'))
            ->assertStatus(200)
            ->assertSee('Amit Telecaller')
            ->assertSee('Interested')
            ->assertSee('Client requested demo tomorrow at 3 PM')
            ->assertDontSee('Add Telecaller')
            ->assertDontSee('Assign Contacts (Daily)');

        // Viewer cannot assign contacts or create telecallers
        $this->actingAs($viewer)->post(route('business.telecallers.store'), [
            'name' => 'Blocked',
            'email' => 'blocked_tc@example.com',
            'password' => 'password123',
        ])->assertStatus(403);
    }
}
