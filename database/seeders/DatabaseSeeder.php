<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Business;
use App\Models\BusinessProfile;
use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use App\Models\ContactTag;
use App\Models\EmailAccount;
use App\Models\EmailLog;
use App\Models\EmailReply;
use App\Models\EmailSequenceStep;
use App\Models\LeadScore;
use App\Models\Note;
use App\Models\SocialPost;
use App\Models\SystemSetting;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. System Settings
        SystemSetting::set('app_title', 'Rova AI CRM', 'general');
        SystemSetting::set('openai_model', 'gpt-4o-mini', 'ai');
        SystemSetting::set('default_daily_limit', 500, 'email');

        // 2. Super Admin Account
        $superAdmin = User::firstOrCreate([
            'email' => 'admin@nexteck365.com',
        ], [
            'name' => 'Super Administrator',
            'role' => 'super_admin',
            'business_id' => null,
            'phone' => '+1-555-0100',
            'status' => 'active',
            'first_login_completed' => true,
            'password' => Hash::make('password123'),
        ]);

        // 3. Business 1: CloudSphere Solutions
        $biz1 = Business::firstOrCreate([
            'name' => 'CloudSphere Solutions',
        ], [
            'uuid' => (string) Str::uuid(),
            'slug' => 'cloudsphere-solutions',
            'website' => 'https://cloudsphere.io',
            'business_type' => 'B2B SaaS / Managed Services',
            'industry' => 'Cloud Infrastructure & DevOps',
            'business_category' => 'Technology',
            'email' => 'contact@cloudsphere.io',
            'phone' => '+1 (415) 890-1234',
            'address' => '500 Howard Street, Suite 400, San Francisco, CA 94105',
            'status' => 'active',
        ]);

        BusinessProfile::updateOrCreate(['business_id' => $biz1->id], [
            'business_type' => 'B2B SaaS & Cloud Engineering',
            'industry' => 'Cloud Infrastructure & DevOps',
            'category' => 'Enterprise Technology',
            'description' => 'We specialize in AWS & GCP infrastructure optimization, Kubernetes multi-cluster management, and cost-reduction audits for fast-growing mid-market companies.',
            'products_services' => 'Cloud Cost Reduction Audits, 24/7 SRE Monitoring, Kubernetes Architecture, Zero-Downtime Migration Services',
            'target_audience' => 'CTOs, VP of Engineering, DevOps Directors, Heads of Infrastructure',
            'ideal_customer_profile' => 'B2B tech and fintech companies with 50 to 1,000 employees spending $20k+/month on cloud infrastructure needing stability and cost discipline.',
            'target_industries' => ['FinTech', 'HealthTech', 'E-commerce', 'Software & SaaS'],
            'target_company_size' => ['51-200 employees', '201-500 employees', '501-1000 employees'],
            'target_countries' => ['United States', 'Canada', 'United Kingdom'],
            'target_locations' => ['California', 'New York', 'Texas', 'Ontario', 'London'],
        ]);

        $admin1 = User::firstOrCreate([
            'email' => 'admin@cloudsphere.io',
        ], [
            'name' => 'Sarah Jenkins',
            'role' => 'business_admin',
            'business_id' => $biz1->id,
            'phone' => '+1 (415) 890-1235',
            'status' => 'active',
            'first_login_completed' => true,
            'password' => Hash::make('password123'),
        ]);

        User::firstOrCreate([
            'email' => 'viewer@cloudsphere.io',
        ], [
            'name' => 'David Miller (Viewer)',
            'role' => 'business_viewer',
            'business_id' => $biz1->id,
            'phone' => '+1 (415) 890-1239',
            'status' => 'active',
            'first_login_completed' => true,
            'password' => Hash::make('password123'),
        ]);

        User::firstOrCreate([
            'email' => 'telecaller@cloudsphere.io',
        ], [
            'name' => 'Priya Verma (Telecaller)',
            'role' => 'telecaller',
            'business_id' => $biz1->id,
            'phone' => '+1 (415) 890-1240',
            'status' => 'active',
            'first_login_completed' => true,
            'password' => Hash::make('password123'),
        ]);

        // Tags for Biz 1
        $tagFintech = ContactTag::firstOrCreate(['business_id' => $biz1->id, 'name' => 'FinTech High Growth'], ['color' => '#0ea5e9']);
        $tagEnterprise = ContactTag::firstOrCreate(['business_id' => $biz1->id, 'name' => 'Enterprise AWS'], ['color' => '#10b981']);
        $tagHealthcare = ContactTag::firstOrCreate(['business_id' => $biz1->id, 'name' => 'HealthTech Compliance'], ['color' => '#8b5cf6']);

        // Contacts for Biz 1
        $contactsData1 = [
            [
                'name' => 'Marcus Vance',
                'company_name' => 'PayFlow Global',
                'email' => 'marcus.vance@payflowglobal.com',
                'phone' => '+1 (212) 555-8932',
                'website' => 'https://payflowglobal.com',
                'industry' => 'FinTech',
                'company_size' => '201-500 employees',
                'country' => 'United States',
                'city' => 'New York',
                'job_title' => 'VP of Engineering',
                'description' => 'Real-time payment rails and global merchant reconciliation engine.',
                'status' => 'prospect',
                'score' => 94,
                'category' => 'Hot',
                'tags' => [$tagFintech->id, $tagEnterprise->id],
            ],
            [
                'name' => 'Elena Rostova',
                'company_name' => 'BioHealth Connect',
                'email' => 'elena.rostova@biohealthconnect.org',
                'phone' => '+1 (617) 555-4421',
                'website' => 'https://biohealthconnect.org',
                'industry' => 'HealthTech',
                'company_size' => '51-200 employees',
                'country' => 'United States',
                'city' => 'Boston',
                'job_title' => 'Chief Technology Officer',
                'description' => 'HIPAA-compliant telemedicine and electronic patient record interoperability.',
                'status' => 'prospect',
                'score' => 88,
                'category' => 'Hot',
                'tags' => [$tagHealthcare->id],
            ],
            [
                'name' => 'David Sterling',
                'company_name' => 'Sterling Retail Cloud',
                'email' => 'david.s@sterlingretail.com',
                'phone' => '+1 (312) 555-0988',
                'website' => 'https://sterlingretail.com',
                'industry' => 'E-commerce',
                'company_size' => '51-200 employees',
                'country' => 'United States',
                'city' => 'Chicago',
                'job_title' => 'Director of Infrastructure',
                'description' => 'Headless commerce storefronts and multi-warehouse inventory syndication.',
                'status' => 'lead',
                'score' => 74,
                'category' => 'Warm',
                'tags' => [$tagEnterprise->id],
            ],
            [
                'name' => 'Chloe Bennett',
                'company_name' => 'Nova Logistics Co',
                'email' => 'chloe@novalogistics.ca',
                'phone' => '+1 (416) 555-7763',
                'website' => 'https://novalogistics.ca',
                'industry' => 'Logistics & Supply Chain',
                'company_size' => '501-1000 employees',
                'country' => 'Canada',
                'city' => 'Toronto',
                'job_title' => 'Head of Technology',
                'description' => 'Fleet telematics, dispatch route optimization and freight brokerage software.',
                'status' => 'lead',
                'score' => 58,
                'category' => 'Medium',
                'tags' => [],
            ],
            [
                'name' => 'Arthur Pendelton',
                'company_name' => 'Local Artisan Bakehouse',
                'email' => 'arthur@localartisanbake.com',
                'phone' => '+1 (503) 555-1212',
                'website' => 'https://localartisanbake.com',
                'industry' => 'Food & Beverage',
                'company_size' => '1-10 employees',
                'country' => 'United States',
                'city' => 'Portland',
                'job_title' => 'Owner',
                'description' => 'Single location bakery selling sourdough loaves and fresh pastries.',
                'status' => 'lead',
                'score' => 18,
                'category' => 'Low',
                'tags' => [],
            ],
        ];

        $createdContacts = [];
        foreach ($contactsData1 as $cd) {
            $scoreVal = $cd['score'];
            $catVal = $cd['category'];
            $tagsList = $cd['tags'];
            unset($cd['score'], $cd['category'], $cd['tags']);

            $cd['business_id'] = $biz1->id;
            $contact = Contact::updateOrCreate(['business_id' => $biz1->id, 'email' => $cd['email']], $cd);

            if (!empty($tagsList)) {
                $contact->tags()->sync($tagsList);
            }

            LeadScore::updateOrCreate(
                ['business_id' => $biz1->id, 'contact_id' => $contact->id, 'is_latest' => true],
                [
                    'score' => $scoreVal,
                    'category' => $catVal,
                    'industry_match' => $scoreVal > 70 ? 95 : 55,
                    'service_relevance' => $scoreVal > 70 ? 90 : 50,
                    'target_audience_match' => $scoreVal > 70 ? 92 : 60,
                    'company_size_match' => $scoreVal > 70 ? 88 : 45,
                    'business_compatibility' => $scoreVal >= 80 ? 'High' : ($scoreVal >= 60 ? 'Moderate' : 'Low'),
                    'summary' => "{$contact->company_name} in {$contact->industry} evaluated. Decision maker {$contact->name} ({$contact->job_title}) is an ideal fit for CloudSphere's AWS cost reduction and Kubernetes reliability suite.",
                    'opportunities' => [
                        "Direct potential to reduce cloud spend by 25-35%",
                        "High need for automated 24/7 Kubernetes cluster resilience",
                    ],
                    'reasons' => [
                        "Decision maker title ({$contact->job_title}) matches target buyer persona",
                        "Firmographic size and vertical align with primary target ICP",
                    ],
                    'recommendation' => $scoreVal >= 80 ? 'Enroll in primary outbound sequence with customized cost reduction case study' : 'Maintain in nurture segment',
                    'missing_information' => [],
                    'confidence' => 92,
                    'tokens_used' => 540,
                    'cost_estimate' => 0.0001,
                ]
            );

            $createdContacts[] = $contact;
        }

        // Email Account for Biz 1
        $account1 = EmailAccount::firstOrCreate([
            'business_id' => $biz1->id,
            'sending_email' => 'sarah@cloudsphere.io',
        ], [
            'name' => 'Sarah Google Workspace SMTP',
            'provider' => 'smtp',
            'sending_name' => 'Sarah Jenkins | CloudSphere',
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_username' => 'sarah@cloudsphere.io',
            'smtp_password' => 'app-password-secret-1234',
            'encryption' => 'tls',
            'sending_domain' => 'cloudsphere.io',
            'daily_limit' => 400,
            'hourly_limit' => 45,
            'sent_today' => 28,
            'sent_this_hour' => 4,
            'warmup_enabled' => true,
            'warmup_day' => 14,
            'warmup_daily_limit' => 50,
            'spf_status' => 'valid',
            'dkim_status' => 'valid',
            'dmarc_status' => 'valid',
            'status' => 'active',
        ]);

        // Campaign for Biz 1
        $camp1 = Campaign::firstOrCreate([
            'business_id' => $biz1->id,
            'name' => 'Q1 FinTech Cloud Cost Reduction Outreach',
        ], [
            'email_account_id' => $account1->id,
            'description' => 'Targeting CTOs and VPs of Engineering at high-growth FinTech companies spending $20k+/mo on AWS/GCP.',
            'objective' => 'Book 15-minute introductory discovery calls for our Cloud Architecture Audit.',
            'min_lead_score' => 60,
            'max_lead_score' => 100,
            'target_industries' => ['FinTech', 'HealthTech', 'E-commerce'],
            'lead_categories' => ['Hot', 'Warm'],
            'status' => 'active',
        ]);

        // 4-Touch Sequence Steps for Camp 1
        $steps1 = [
            [
                'step_number' => 1,
                'step_title' => 'Initial Introduction',
                'delay_days' => 0,
                'delay_hours' => 0,
                'subject' => "Quick question regarding {company}'s AWS/GCP architecture",
                'body_template' => "Hi {first_name},\n\nI came across {company}'s growth in {industry} and wanted to reach out directly.\n\nWe recently partnered with a peer organization to optimize their multi-cluster Kubernetes environment, cutting their AWS compute bill by 32% with zero downtime.\n\nAre you open to a brief 10-minute introductory call next Tuesday to see if there might be parallel efficiencies for {company}?\n\nBest regards,\n{sender_name}\n\nTo opt-out: {unsubscribe_url}",
            ],
            [
                'step_number' => 2,
                'step_title' => 'First Follow-up',
                'delay_days' => 4,
                'delay_hours' => 0,
                'subject' => "Idea for {company} / Quick follow-up",
                'body_template' => "Hi {first_name},\n\nFollowing up on my previous note. One recurring trend we see among {industry} engineering leads is container sprawl driving up unmonitored infrastructure costs.\n\nWe put together a 3-page teardown on eliminating hidden egress and idle pod overhead without altering code.\n\nWould you like me to send that resource over?\n\nWarmly,\n{sender_name}\n\nUnsubscribe: {unsubscribe_url}",
            ],
            [
                'step_number' => 3,
                'step_title' => 'Value Proposition',
                'delay_days' => 4,
                'delay_hours' => 0,
                'subject' => "Resource for {company}: Zero-risk cloud audit",
                'body_template' => "Hi {first_name},\n\nI know your week is packed steering engineering deliverables at {company}.\n\nHere is how our guarantee works for {industry} firms:\n1. Non-invasive read-only IAM audit in 48 hours\n2. Guaranteed minimum 20% cloud spend reduction identified\n3. Zero fees unless our recommendations unlock immediate verified savings\n\nWould Thursday at 2:00 PM work for a quick review?\n\nBest,\n{sender_name}\n\nUnsubscribe: {unsubscribe_url}",
            ],
            [
                'step_number' => 4,
                'step_title' => 'Final Follow-up',
                'delay_days' => 5,
                'delay_hours' => 0,
                'subject' => "Closing the loop for {company}",
                'body_template' => "Hi {first_name},\n\nI haven't heard back, so I assume optimizing cloud infrastructure isn't a top priority right now.\n\nI don't want to clutter your inbox. If timing opens up later this year, feel free to ping me anytime.\n\nWishing you and the entire {company} team great success!\n\nBest regards,\n{sender_name}\n\nOpt-out: {unsubscribe_url}",
            ],
        ];

        foreach ($steps1 as $st) {
            EmailSequenceStep::updateOrCreate(
                ['campaign_id' => $camp1->id, 'step_number' => $st['step_number']],
                $st
            );
        }

        // Enroll Contacts into Campaign 1
        foreach ([$createdContacts[0], $createdContacts[1], $createdContacts[2]] as $idx => $contact) {
            $campContact = CampaignContact::updateOrCreate(
                ['campaign_id' => $camp1->id, 'contact_id' => $contact->id],
                [
                    'current_step' => $idx === 0 ? 1 : 2,
                    'status' => $idx === 0 ? 'replied' : 'in_progress',
                    'next_send_at' => $idx === 0 ? null : now()->addDays(2),
                    'enrolled_at' => now()->subDays(6),
                ]
            );

            // Create sample Email Log
            $token = (string) Str::uuid();
            $log = EmailLog::create([
                'business_id' => $biz1->id,
                'campaign_id' => $camp1->id,
                'campaign_contact_id' => $campContact->id,
                'contact_id' => $contact->id,
                'email_account_id' => $account1->id,
                'step_number' => 1,
                'tracking_token' => $token,
                'recipient_email' => $contact->email,
                'subject' => "Quick question regarding {$contact->company_name}'s AWS/GCP architecture",
                'body' => "Hi {$contact->name},\n\nI came across {$contact->company_name}'s growth...",
                'status' => $idx === 0 ? 'replied' : 'opened',
                'sent_at' => now()->subDays(5),
                'delivered_at' => now()->subDays(5),
                'opened_at' => now()->subDays(4),
                'clicked_at' => $idx === 0 ? now()->subDays(4) : null,
            ]);

            // If contact 0 (Marcus Vance), create an interested reply!
            if ($idx === 0) {
                EmailReply::create([
                    'business_id' => $biz1->id,
                    'campaign_id' => $camp1->id,
                    'contact_id' => $contact->id,
                    'email_log_id' => $log->id,
                    'sender_email' => $contact->email,
                    'subject' => 'Re: Quick question regarding PayFlow Global architecture',
                    'body' => "Hi Sarah,\n\nThanks for reaching out. We actually migrated two large services to EKS last quarter and our bill spiked significantly.\n\nLet's chat next Tuesday at 11am EST. Send over a calendar invite.\n\nBest,\nMarcus Vance\nVP Engineering",
                    'ai_classification' => 'Meeting Requested',
                    'confidence' => 96,
                    'is_read' => true,
                    'received_at' => now()->subDays(3),
                ]);

                Task::create([
                    'business_id' => $biz1->id,
                    'contact_id' => $contact->id,
                    'assigned_to' => $admin1->id,
                    'title' => "Send calendar invite & prep cloud teardown for Marcus Vance (PayFlow)",
                    'description' => "Marcus agreed to call on Tuesday at 11am EST regarding EKS cost spike.",
                    'due_date' => now()->addDay(),
                    'priority' => 'high',
                    'status' => 'pending',
                ]);

                Note::create([
                    'business_id' => $biz1->id,
                    'contact_id' => $contact->id,
                    'user_id' => $admin1->id,
                    'content' => 'High enthusiasm response from Marcus. Mentioned recent migration to AWS EKS with severe bill spike. Prime candidate for our full architecture audit.',
                ]);
            }
        }

        // Date-Wise Blogs for Biz 1
        Blog::updateOrCreate(
            ['business_id' => $biz1->id, 'slug' => 'kubernetes-cost-optimization-2026'],
            [
                'user_id' => $admin1->id,
                'title' => 'Kubernetes Multi-Cluster Cost Optimization Strategies in 2026',
                'excerpt' => 'A hands-on teardown of cutting unmonitored cluster egress and idle pod overhead without sacrificing high availability.',
                'content' => '<h2>The Hidden Overhead in Container Orchestration</h2><p>As modern organizations scale their Kubernetes footprints across multiple availability zones and cloud providers, cost sprawl often emerges without warning. In this guide, we dive into practical techniques to rightsize compute resources and automate cluster autoscaling.</p><h3>1. Rightsizing Resource Requests</h3><p>Setting realistic CPU and memory limits is the foundation of predictable cluster expenditures. Over-provisioning leads to idle node capacity that inflates billing.</p><blockquote>"Real efficiency comes from continuously aligning cluster allocations with actual workload demands."</blockquote><h3>2. Node Pool Optimization</h3><p>Utilizing Spot/Preemptible instances for stateless microservices can reduce infrastructure costs by up to 60%.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=80',
                'published_date' => now()->format('Y-m-d'),
                'status' => 'published',
                'is_posted_on_website' => true,
                'posted_on_website_at' => now()->subHours(4),
                'ai_generated' => true,
                'seo_keywords' => 'Kubernetes, Cloud Cost, AWS EKS, DevOps',
            ]
        );

        Blog::updateOrCreate(
            ['business_id' => $biz1->id, 'slug' => 'cto-playbook-fintech-cloud-architecture'],
            [
                'user_id' => $admin1->id,
                'title' => 'The CTO Playbook: Engineering Resilient FinTech Cloud Architecture',
                'excerpt' => 'How top FinTech leaders ensure 99.999% uptime while maintaining PCI-DSS and SOC2 compliance across AWS environments.',
                'content' => '<h2>Balancing Regulatory Compliance and Release Velocity</h2><p>Financial technology platforms operate under strict regulatory standards that demand automated audits and zero-downtime deployment pipelines.</p><h3>Key Architectural Pillars</h3><ul><li>Zero-trust networking across VPC peering links</li><li>Automated immutable infrastructure deployment</li><li>Real-time threat monitoring and incident response</li></ul>',
                'featured_image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80',
                'published_date' => now()->addDay()->format('Y-m-d'),
                'status' => 'scheduled',
                'is_posted_on_website' => false,
                'posted_on_website_at' => null,
                'ai_generated' => false,
                'seo_keywords' => 'FinTech, Cloud Security, AWS, CTO Leadership',
            ]
        );

        // Date-Wise Social Media Posts for Biz 1
        SocialPost::firstOrCreate(
            ['business_id' => $biz1->id, 'title' => '3 Surprising Sources of Kubernetes Cloud Waste in 2026'],
            [
                'user_id' => $admin1->id,
                'caption' => "🚀 3 Surprising Sources of Kubernetes Cloud Waste in 2026\n\nIs your infrastructure spend growing faster than your active user base?\n\nHere are 3 hidden leaks we consistently uncover during cloud audits:\n\n✨ 1. Idle node allocations caused by over-conservative memory buffers.\n📊 2. Unmonitored cross-AZ data egress fees.\n💡 3. Orphaned persistent volume snapshots from decommissioned test pods.\n\nAt CloudSphere Solutions, we engineer scalable, automated cloud architecture that trims waste without sacrificing 99.999% availability.\n\n👇 Drop a comment below: What cloud provider is your team using this year?\n\n🔗 Link in bio to download our Free Cloud Audit Checklist!",
                'scheduled_date' => now()->format('Y-m-d'),
                'media_type' => 'image',
                'media_url' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
                'platforms' => ['instagram', 'facebook', 'linkedin', 'tiktok'],
                'hashtags' => '#CloudComputing #DevOps #Kubernetes #FinOps #AWS #TechLeadership #ScaleUp',
                'status' => 'scheduled',
                'is_instagram_posted' => true,
                'instagram_posted_at' => now()->subHours(2),
                'is_facebook_posted' => true,
                'facebook_posted_at' => now()->subHours(2),
                'is_linkedin_posted' => false,
                'linkedin_posted_at' => null,
                'is_tiktok_posted' => false,
                'tiktok_posted_at' => null,
                'ai_generated' => true,
            ]
        );

        SocialPost::firstOrCreate(
            ['business_id' => $biz1->id, 'title' => 'Why SRE Automation is the Ultimate Growth Lever for Modern CTOs'],
            [
                'user_id' => $admin1->id,
                'caption' => "⚡ Why SRE Automation is the Ultimate Growth Lever for Modern CTOs\n\nHigh-velocity release cadence shouldn't come with 3 AM pager duty nightmares.\n\nWhen your team automates self-healing infrastructure, your senior engineers can focus on building revenue-generating features instead of firefighting alerts.\n\n📈 99.999% uptime\n📉 45% lower mean-time-to-resolution (MTTR)\n🚀 Predictable zero-downtime canary deployments\n\nRead our comprehensive breakdown at cloudsphere.io!",
                'scheduled_date' => now()->addDay()->format('Y-m-d'),
                'media_type' => 'image',
                'media_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'platforms' => ['instagram', 'facebook', 'linkedin', 'tiktok'],
                'hashtags' => '#SRE #DevOpsCulture #EngineeringLeadership #CTO #AWSCloud #Infrastructure',
                'status' => 'scheduled',
                'is_instagram_posted' => false,
                'is_facebook_posted' => false,
                'is_linkedin_posted' => false,
                'is_tiktok_posted' => false,
                'ai_generated' => false,
            ]
        );

        // 4. Business 2: Apex B2B Growth Engine
        $biz2 = Business::firstOrCreate([
            'name' => 'Apex B2B Growth Engine',
        ], [
            'uuid' => (string) Str::uuid(),
            'slug' => 'apex-b2b-growth-engine',
            'website' => 'https://apexgrowth.com',
            'business_type' => 'Performance Marketing & Lead Agency',
            'industry' => 'Marketing & Advertising',
            'business_category' => 'Agency',
            'email' => 'hello@apexgrowth.com',
            'phone' => '+1 (512) 555-9011',
            'address' => '100 Congress Avenue, Austin, TX 78701',
            'status' => 'active',
        ]);

        BusinessProfile::updateOrCreate(['business_id' => $biz2->id], [
            'business_type' => 'B2B Growth Agency',
            'industry' => 'Marketing & Advertising',
            'category' => 'Demand Generation',
            'description' => 'We engineer hyper-targeted outbound demand generation pipelines and qualified sales appointments for Series A-C SaaS companies.',
            'products_services' => 'Cold Email Outbound Infrastructure, Account-Based Marketing, SDR as a Service, Pipeline Analytics',
            'target_audience' => 'Chief Revenue Officers, VPs of Sales, Founders',
            'ideal_customer_profile' => 'B2B SaaS companies with ARR between $2M and $30M wanting predictable pipeline growth.',
            'target_industries' => ['Software & SaaS', 'Cybersecurity', 'HR Tech'],
            'target_company_size' => ['25-100 employees', '101-250 employees'],
            'target_countries' => ['United States', 'Australia'],
            'target_locations' => ['Austin', 'San Francisco', 'Sydney', 'Denver'],
        ]);

        User::firstOrCreate([
            'email' => 'admin@apexgrowth.com',
        ], [
            'name' => 'Alexander Reed',
            'role' => 'business_admin',
            'business_id' => $biz2->id,
            'phone' => '+1 (512) 555-9012',
            'status' => 'active',
            'first_login_completed' => true,
            'password' => Hash::make('password123'),
        ]);

        $account2 = EmailAccount::firstOrCreate([
            'business_id' => $biz2->id,
            'sending_email' => 'alex@apexgrowth.com',
        ], [
            'name' => 'Alex SendGrid Dedicated IP',
            'provider' => 'sendgrid',
            'sending_name' => 'Alex Reed | Apex Growth',
            'smtp_host' => 'smtp.sendgrid.net',
            'smtp_port' => 587,
            'smtp_username' => 'apikey',
            'smtp_password' => 'SG.sample_demo_key_992182741982',
            'encryption' => 'tls',
            'sending_domain' => 'apexgrowth.com',
            'daily_limit' => 600,
            'hourly_limit' => 60,
            'sent_today' => 15,
            'sent_this_hour' => 2,
            'warmup_enabled' => false,
            'spf_status' => 'valid',
            'dkim_status' => 'valid',
            'dmarc_status' => 'valid',
            'status' => 'active',
        ]);
    }
}
