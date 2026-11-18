<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Business;
use App\Models\User;
use App\Services\OpenAIService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BlogManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_business_admin_can_view_date_wise_blogs(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $response = $this->actingAs($admin)->get(route('business.blogs.index'));
        $response->assertStatus(200);
        $response->assertSee('Date-Wise Blog Management');
        $response->assertSee('Kubernetes Multi-Cluster Cost Optimization');
    }

    public function test_business_admin_can_create_manual_blog_date_wise(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $postData = [
            'title' => 'Building Cloud-Native Observability in 2026',
            'published_date' => now()->addDays(3)->format('Y-m-d'),
            'excerpt' => 'An in-depth guide to distributed tracing and telemetry.',
            'content' => '<h2>Observability Best Practices</h2><p>Telemetry pipelines must be streamlined to prevent log fatigue.</p>',
            'status' => 'published',
            'is_posted_on_website' => '1',
            'featured_image_url' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80',
            'seo_keywords' => 'Observability, OpenTelemetry, Distributed Tracing',
        ];

        $response = $this->actingAs($admin)->post(route('business.blogs.store'), $postData);
        $response->assertRedirect();

        $blog = Blog::where('title', 'Building Cloud-Native Observability in 2026')->first();
        $this->assertNotNull($blog);
        $this->assertEquals($biz->id, $blog->business_id);
        $this->assertTrue($blog->is_posted_on_website);
        $this->assertNotNull($blog->posted_on_website_at);
    }

    public function test_ai_blog_generation_returns_fillable_structure(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $response = $this->actingAs($admin)->postJson(route('business.blogs.generate_ai'), [
            'topic' => 'Zero Downtime Database Migrations',
            'target_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'title',
                'excerpt',
                'content',
                'seo_keywords',
                'featured_image_url',
            ]
        ]);

        $data = $response->json('data');
        $this->assertNotEmpty($data['title']);
        $this->assertNotEmpty($data['content']);
        $this->assertStringContainsString('<h2>', $data['content']);
        $this->assertNotEmpty($data['featured_image_url']);
    }

    public function test_toggle_mark_as_posted_on_website(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $blog = Blog::create([
            'business_id' => $biz->id,
            'user_id' => $admin->id,
            'title' => 'Pending Upload Blog Article',
            'published_date' => now()->format('Y-m-d'),
            'content' => '<p>Article body</p>',
            'status' => 'draft',
            'is_posted_on_website' => false,
        ]);

        // Toggle to true
        $response = $this->actingAs($admin)->patch(route('business.blogs.toggle_website', $blog->id));
        $response->assertRedirect();

        $blog->refresh();
        $this->assertTrue($blog->is_posted_on_website);
        $this->assertNotNull($blog->posted_on_website_at);

        // Toggle back to false
        $this->actingAs($admin)->patch(route('business.blogs.toggle_website', $blog->id));
        $blog->refresh();
        $this->assertFalse($blog->is_posted_on_website);
        $this->assertNull($blog->posted_on_website_at);
    }

    public function test_tenant_isolation_on_blogs(): void
    {
        $biz1 = Business::where('name', 'CloudSphere Solutions')->first();
        $biz2 = Business::where('name', 'Apex B2B Growth Engine')->first();

        $admin1 = User::where('business_id', $biz1->id)->first();

        $blogBiz2 = Blog::create([
            'business_id' => $biz2->id,
            'title' => 'Apex Exclusive Outbound Secrets',
            'published_date' => now()->format('Y-m-d'),
            'content' => '<p>Confidential Growth Agency Strategy</p>',
            'status' => 'published',
        ]);

        // Admin 1 cannot access Biz 2 blog
        $response = $this->actingAs($admin1)->get(route('business.blogs.show', $blogBiz2->id));
        $response->assertStatus(404);
    }
}
