<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\SocialPost;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SocialMediaManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_business_admin_can_view_social_planner(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $response = $this->actingAs($admin)->get(route('business.social-posts.index'));
        $response->assertStatus(200);
        $response->assertSee('Daily Social Media Planner');
        $response->assertSee('Instagram');
        $response->assertSee('Facebook');
        $response->assertSee('LinkedIn');
        $response->assertSee('TikTok');
    }

    public function test_business_admin_can_create_manual_daily_social_post(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $postData = [
            'title' => 'Scaling Kubernetes Without Breaking the Bank in 2026',
            'scheduled_date' => now()->format('Y-m-d'),
            'caption' => "🚀 Are cloud bills spiraling out of control?\n\nHere are 3 tips to cut infrastructure spend without sacrificing performance:\n1. Rightsizing pods\n2. Spot instances\n3. Observability",
            'media_type' => 'image',
            'platforms' => ['instagram', 'facebook', 'linkedin', 'tiktok'],
            'hashtags' => '#DevOps #Kubernetes #CloudCost #FinOps',
            'status' => 'scheduled',
            'media_url' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
            'is_instagram_posted' => '1',
            'is_facebook_posted' => '0',
            'is_linkedin_posted' => '0',
            'is_tiktok_posted' => '0',
        ];

        $response = $this->actingAs($admin)->post(route('business.social-posts.store'), $postData);
        $response->assertRedirect();

        $post = SocialPost::where('title', 'Scaling Kubernetes Without Breaking the Bank in 2026')->first();
        $this->assertNotNull($post);
        $this->assertEquals($biz->id, $post->business_id);
        $this->assertTrue($post->is_instagram_posted);
        $this->assertNotNull($post->instagram_posted_at);
        $this->assertFalse($post->is_facebook_posted);
        $this->assertNull($post->facebook_posted_at);
    }

    public function test_admin_can_toggle_individual_platform_done_status(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $post = SocialPost::create([
            'business_id' => $biz->id,
            'user_id' => $admin->id,
            'title' => 'Productivity Hacks for Modern Tech Teams',
            'caption' => 'Boost team output with intelligent CRM automations.',
            'scheduled_date' => now()->format('Y-m-d'),
            'media_type' => 'image',
            'platforms' => ['instagram', 'facebook', 'linkedin', 'tiktok'],
            'status' => 'scheduled',
            'is_instagram_posted' => false,
            'is_facebook_posted' => false,
            'is_linkedin_posted' => false,
            'is_tiktok_posted' => false,
        ]);

        // Toggle Instagram to Done
        $response = $this->actingAs($admin)->patch(route('business.social-posts.toggle_platform', [$post->id, 'instagram']));
        $response->assertRedirect();

        $post->refresh();
        $this->assertTrue($post->is_instagram_posted);
        $this->assertNotNull($post->instagram_posted_at);

        // Toggle Facebook to Done via JSON
        $responseJson = $this->actingAs($admin)->patchJson(route('business.social-posts.toggle_platform', [$post->id, 'facebook']));
        $responseJson->assertStatus(200);
        $responseJson->assertJson(['success' => true, 'platform' => 'facebook', 'is_posted' => true]);

        $post->refresh();
        $this->assertTrue($post->is_facebook_posted);
        $this->assertNotNull($post->facebook_posted_at);

        // Toggle Instagram back to Pending
        $this->actingAs($admin)->patch(route('business.social-posts.toggle_platform', [$post->id, 'instagram']));
        $post->refresh();
        $this->assertFalse($post->is_instagram_posted);
        $this->assertNull($post->instagram_posted_at);
    }

    public function test_admin_can_toggle_all_platforms_done_at_once(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $post = SocialPost::create([
            'business_id' => $biz->id,
            'user_id' => $admin->id,
            'title' => 'Weekly Thought Leadership Roundup',
            'caption' => 'The latest trends shaping enterprise tech.',
            'scheduled_date' => now()->format('Y-m-d'),
            'media_type' => 'image',
            'platforms' => ['instagram', 'facebook', 'linkedin', 'tiktok'],
            'status' => 'scheduled',
            'is_instagram_posted' => false,
            'is_facebook_posted' => false,
            'is_linkedin_posted' => false,
            'is_tiktok_posted' => false,
        ]);

        $response = $this->actingAs($admin)->patchJson(route('business.social-posts.toggle_platform', [$post->id, 'all']));
        $response->assertStatus(200);
        $response->assertJson(['success' => true, 'all_done' => true]);

        $post->refresh();
        $this->assertTrue($post->is_instagram_posted);
        $this->assertTrue($post->is_facebook_posted);
        $this->assertTrue($post->is_linkedin_posted);
        $this->assertTrue($post->is_tiktok_posted);
        $this->assertEquals('published', $post->status);
    }

    public function test_ai_social_post_generation_returns_fillable_structure(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $response = $this->actingAs($admin)->postJson(route('business.social-posts.generate_ai'), [
            'topic' => 'AI Automated Lead Scoring Best Practices',
            'scheduled_date' => now()->format('Y-m-d'),
            'tone' => 'engaging',
            'platforms' => ['instagram', 'facebook', 'linkedin', 'tiktok'],
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'data' => [
                'title',
                'caption',
                'hashtags',
                'media_url',
                'media_type',
            ]
        ]);
        $this->assertEquals('success', $response->json('status'));
        $this->assertNotEmpty($response->json('data.caption'));
        $this->assertNotEmpty($response->json('data.hashtags'));
    }

    public function test_tenant_isolation_prevents_viewing_other_business_social_post(): void
    {
        $biz1 = Business::where('name', 'CloudSphere Solutions')->first();
        $biz2 = Business::where('name', 'Apex B2B Growth Engine')->first();

        $admin1 = User::where('business_id', $biz1->id)->first();
        $admin2 = User::where('business_id', $biz2->id)->first();

        $postBiz1 = SocialPost::create([
            'business_id' => $biz1->id,
            'user_id' => $admin1->id,
            'title' => 'Biz 1 Confidential Social Strategy',
            'caption' => 'Confidential campaign copy.',
            'scheduled_date' => now()->format('Y-m-d'),
            'media_type' => 'image',
            'platforms' => ['instagram', 'linkedin'],
            'status' => 'draft',
        ]);

        // Admin of Biz 2 tries to access Biz 1's post
        $response = $this->actingAs($admin2)->get(route('business.social-posts.show', $postBiz1->id));
        $response->assertStatus(404);

        // Admin of Biz 2 tries to toggle platform on Biz 1's post
        $responseToggle = $this->actingAs($admin2)->patch(route('business.social-posts.toggle_platform', [$postBiz1->id, 'instagram']));
        $responseToggle->assertStatus(404);
    }
}
