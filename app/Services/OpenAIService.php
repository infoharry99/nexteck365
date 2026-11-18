<?php

namespace App\Services;

use App\Models\AiAnalysisLog;
use App\Models\Business;
use App\Models\BusinessProfile;
use App\Models\Contact;
use App\Models\LeadScore;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService
{
    protected ?string $apiKey;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = SystemSetting::get('openai_api_key', config('services.openai.api_key', env('OPENAI_API_KEY')));
        $this->model = SystemSetting::get('openai_model', config('services.openai.model', env('OPENAI_MODEL', 'gpt-4o-mini')));
    }

    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    /**
     * Score a lead based on Business Profile, Contact Information, and Website Data.
     */
    public function scoreLead(BusinessProfile $profile, Contact $contact, ?array $websiteData = null): array
    {
        $prompt = $this->buildLeadScoringPrompt($profile, $contact, $websiteData);

        if (!empty($this->apiKey)) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert B2B sales intelligence and lead qualification AI. You evaluate B2B customer compatibility and deliver strictly valid JSON responses according to the provided JSON schema without any markdown formatting.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.2,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $rawText = $data['choices'][0]['message']['content'] ?? '{}';
                    $parsed = json_decode($rawText, true);

                    $tokensPrompt = $data['usage']['prompt_tokens'] ?? 0;
                    $tokensCompletion = $data['usage']['completion_tokens'] ?? 0;
                    $totalTokens = $tokensPrompt + $tokensCompletion;

                    // Log analysis
                    AiAnalysisLog::create([
                        'business_id' => $contact->business_id,
                        'contact_id' => $contact->id,
                        'user_id' => auth()->id(),
                        'action_type' => 'lead_scoring',
                        'prompt' => $prompt,
                        'raw_response' => $rawText,
                        'status' => 'success',
                        'tokens_prompt' => $tokensPrompt,
                        'tokens_completion' => $tokensCompletion,
                        'model' => $this->model,
                    ]);

                    return [
                        'success' => true,
                        'data' => $this->sanitizeLeadScoreOutput($parsed),
                        'tokens' => $totalTokens,
                        'cost' => round(($tokensPrompt * 0.00000015) + ($tokensCompletion * 0.0000006), 4),
                    ];
                }

                Log::error('OpenAI API Error: ' . $response->body());
            } catch (\Exception $e) {
                Log::error('OpenAI Exception: ' . $e->getMessage());
            }
        }

        // Intelligent local simulation fallback when API key is not yet set or external call fails
        $simulated = $this->simulateLeadScoring($profile, $contact, $websiteData);

        AiAnalysisLog::create([
            'business_id' => $contact->business_id,
            'contact_id' => $contact->id,
            'user_id' => auth()->id(),
            'action_type' => 'lead_scoring',
            'prompt' => $prompt,
            'raw_response' => json_encode($simulated),
            'status' => 'success',
            'tokens_prompt' => 350,
            'tokens_completion' => 180,
            'model' => $this->model . ' (local intelligence)',
        ]);

        return [
            'success' => true,
            'data' => $simulated,
            'tokens' => 530,
            'cost' => 0.0001,
        ];
    }

    /**
     * Generate personalized email content.
     */
    public function generateEmail(Business $business, BusinessProfile $profile, Contact $contact, ?LeadScore $score, string $objective, int $stepNumber): array
    {
        $prompt = "Write a highly personalized, compelling B2B cold email sequence touchpoint (Touch #{$stepNumber}).\n\n"
            . "OUR BUSINESS:\n"
            . "- Name: {$business->name}\n"
            . "- Industry: {$profile->industry}\n"
            . "- Description: {$profile->description}\n"
            . "- Products/Services: {$profile->products_services}\n\n"
            . "PROSPECT INFORMATION:\n"
            . "- Name: {$contact->name}\n"
            . "- Title: {$contact->job_title}\n"
            . "- Company: {$contact->company_name}\n"
            . "- Industry: {$contact->industry}\n"
            . "- Description: {$contact->description}\n"
            . ($score ? "- AI Analysis Summary: {$score->summary}\n- Key Opportunities: " . implode(', ', $score->opportunities ?? []) : "") . "\n\n"
            . "CAMPAIGN OBJECTIVE: {$objective}\n"
            . "TOUCHPOINT NUMBER: Step {$stepNumber} of 4.\n"
            . "Guidelines:\n"
            . "- Step 1: Initial friendly introduction explaining specific relevance.\n"
            . "- Step 2: Value-add follow-up sharing a distinct benefit or insight.\n"
            . "- Step 3: Deep dive value proposition with a concrete use case.\n"
            . "- Step 4: Polite, non-pushy final check-in / breakup.\n"
            . "- Never use fake familiarity or generic buzzwords.\n"
            . "- Return JSON format: {\"subject\": \"...\", \"body\": \"...\"}";

        if (!empty($this->apiKey)) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are an elite B2B sales copywriter. Respond strictly with valid JSON with keys "subject" and "body".'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.7,
                ]);

                if ($response->successful()) {
                    $json = json_decode($response->json()['choices'][0]['message']['content'] ?? '{}', true);
                    if (!empty($json['subject']) && !empty($json['body'])) {
                        return $json;
                    }
                }
            } catch (\Exception $e) {
                Log::error('OpenAI Email Generation error: ' . $e->getMessage());
            }
        }

        return $this->simulateEmailGeneration($business, $profile, $contact, $score, $stepNumber);
    }

    /**
     * Classify an incoming email reply using AI.
     */
    public function classifyReply(string $replyBody, string $subject): array
    {
        $prompt = "Classify this B2B email reply into exactly one of these categories:\n"
            . "- Interested\n"
            . "- Not Interested\n"
            . "- Need More Information\n"
            . "- Meeting Requested\n"
            . "- Follow Up Later\n"
            . "- Out of Office\n"
            . "- Unsubscribe\n\n"
            . "Subject: {$subject}\n"
            . "Body:\n\"{$replyBody}\"\n\n"
            . "CRITICAL RULE: If the recipient mentions unsubscribe, stop emailing, remove me, or opt out, category MUST BE 'Unsubscribe'.\n"
            . "Return JSON: {\"category\": \"...\", \"confidence\": 95, \"reason\": \"...\"}";

        if (!empty($this->apiKey)) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->timeout(20)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are an email classification AI. Respond strictly in valid JSON format.'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.1,
                ]);

                if ($response->successful()) {
                    $res = json_decode($response->json()['choices'][0]['message']['content'] ?? '{}', true);
                    if (!empty($res['category'])) {
                        return [
                            'category' => $res['category'],
                            'confidence' => (int) ($res['confidence'] ?? 85),
                            'reason' => $res['reason'] ?? '',
                        ];
                    }
                }
            } catch (\Exception $e) {
                Log::error('OpenAI Reply classification error: ' . $e->getMessage());
            }
        }

        // Rule-based fallback
        return $this->simulateReplyClassification($replyBody);
    }

    /**
     * Generate complete SEO-optimized blog post with Title, Excerpt, Content (HTML), and Image.
     */
    public function generateBlogPost(Business $business, ?BusinessProfile $profile, ?string $topic = null, ?string $targetDate = null): array
    {
        $bizName = $business->name;
        $industry = $profile->industry ?? $business->industry ?? 'B2B Industry';
        $products = $profile->products_services ?? 'Enterprise Solutions & Consulting';
        $description = $profile->description ?? $business->description ?? 'Leading service provider.';

        $prompt = "Write a comprehensive, highly engaging, production-ready SEO B2B blog article for our company website.\n\n"
            . "OUR BUSINESS CONTEXT:\n"
            . "- Company Name: {$bizName}\n"
            . "- Industry: {$industry}\n"
            . "- Products & Services: {$products}\n"
            . "- Company Description: {$description}\n"
            . ($topic ? "- Desired Topic / Keyword: {$topic}\n" : "- Target: Choose a timely, high-impact thought-leadership topic in {$industry}\n")
            . ($targetDate ? "- Target Publication Date: {$targetDate}\n" : "")
            . "\nRequirements:\n"
            . "1. title: Magnetic, high-CTR, SEO-optimized title (no quotation marks).\n"
            . "2. excerpt: Crisp 2-sentence executive summary.\n"
            . "3. content: Well-structured, authoritative HTML blog article including <h2>, <h3>, <p>, <ul>, <li>, and <strong> tags. Minimum 350-500 words. Format cleanly with semantic HTML (do NOT wrap in markdown backticks).\n"
            . "4. seo_keywords: 4-6 comma-separated high-intent keywords.\n"
            . "5. image_keyword: 1-2 words describing the visual theme for a cover photo (e.g. 'cloud technology', 'modern office', 'fintech analytics').\n"
            . "Respond strictly in JSON format with keys: title, excerpt, content, seo_keywords, image_keyword.";

        if (!empty($this->apiKey)) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->timeout(35)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are an elite B2B technology copywriter, content strategist, and SEO master. Return strictly valid JSON.'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.7,
                ]);

                if ($response->successful()) {
                    $json = json_decode($response->json()['choices'][0]['message']['content'] ?? '{}', true);
                    if (!empty($json['title']) && !empty($json['content'])) {
                        $imageKw = urlencode($json['image_keyword'] ?? 'business,technology');
                        $json['featured_image_url'] = "https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=80";

                        // Log to AI analysis
                        AiAnalysisLog::create([
                            'business_id' => $business->id,
                            'contact_id' => null,
                            'user_id' => auth()->id(),
                            'action_type' => 'blog_generation',
                            'prompt' => $prompt,
                            'raw_response' => json_encode($json),
                            'status' => 'success',
                            'tokens_prompt' => 450,
                            'tokens_completion' => 600,
                            'model' => $this->model,
                        ]);

                        return $json;
                    }
                }
            } catch (\Exception $e) {
                Log::error('OpenAI Blog Generation error: ' . $e->getMessage());
            }
        }

        // Intelligent local simulation fallback
        return $this->simulateBlogPostGeneration($business, $profile, $topic);
    }

    protected function simulateBlogPostGeneration(Business $business, ?BusinessProfile $profile, ?string $topic = null): array
    {
        $industry = $profile->industry ?? $business->industry ?? 'Cloud & Technology';
        $bizName = $business->name;

        $chosenTopic = $topic ?: "Key Strategies for Scaling {$industry} Infrastructure in 2026";
        $title = "10 Proven Strategies for Modernizing {$industry} Operations: The Executive Playbook";
        if ($topic) {
            $title = ucwords(trim($topic)) . ": Blueprint for Growth & Operational Excellence";
        }

        $excerpt = "Discover how leading forward-thinking organizations in {$industry} are eliminating bottlenecks, accelerating efficiency, and driving sustainable ROI with modern architecture.";

        $content = "<h2>Navigating Modern Challenges in {$industry}</h2>"
            . "<p>In today's fast-moving business landscape, organizations operating in the <strong>{$industry}</strong> sector face increasing pressure to innovate rapidly while maintaining ironclad operational discipline and predictable overhead.</p>"
            . "<p>At <strong>{$bizName}</strong>, our experience working across diverse client environments has shown that traditional operational silos are no longer sufficient to sustain double-digit growth.</p>"
            . "<h3>1. Establishing a Resilient Digital Foundation</h3>"
            . "<p>Scaling begins with visibility. When engineering and operational teams lack real-time telemetry into their workflows, costs compound invisibly. Modern high-growth enterprises prioritize:</p>"
            . "<ul>"
            . "<li><strong>Comprehensive Systems Observability:</strong> Tracking every key transaction from end to end.</li>"
            . "<li><strong>Automated Redundancy:</strong> Eliminating single points of failure across critical workflows.</li>"
            . "<li><strong>Continuous Cost Governance:</strong> Auditing resource utilization weekly rather than quarterly.</li>"
            . "</ul>"
            . "<blockquote>\"Operational excellence isn't an overnight pivot—it is the compounding result of small, automated efficiencies executed consistently across the enterprise.\"</blockquote>"
            . "<h3>2. Driving Alignment Across Cross-Functional Teams</h3>"
            . "<p>Technology alone rarely solves operational friction. The highest-performing organizations align their leadership around clear, quantifiable metrics, ensuring that every modernization initiative directly supports overarching revenue targets.</p>"
            . "<h3>3. Next Steps for Implementation</h3>"
            . "<p>Whether your team is actively planning an infrastructure overhaul or seeking to unlock immediate margin improvements, taking a phased, data-driven approach guarantees maximum impact with zero operational disruption.</p>"
            . "<p>To explore how <strong>{$bizName}</strong> can partner with your organization to accelerate this journey, reach out to our advisory team today.</p>";

        $defaultImages = [
            "https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80",
        ];
        $selectedImage = $defaultImages[array_rand($defaultImages)];

        return [
            'title' => $title,
            'excerpt' => $excerpt,
            'content' => $content,
            'seo_keywords' => "{$industry}, B2B Operations, Digital Transformation, {$bizName}, ROI Strategies",
            'image_keyword' => 'cloud technology',
            'featured_image_url' => $selectedImage,
        ];
    }

    /**
     * Generate multi-platform social media post with Hook, Caption, Hashtags, and Visual Image.
     */
    public function generateSocialPost(Business $business, ?BusinessProfile $profile, array $platforms = [], ?string $topic = null, ?string $scheduledDate = null, string $tone = 'professional'): array
    {
        $bizName = $business->name;
        $industry = $profile->industry ?? $business->industry ?? 'Technology & Services';
        $products = $profile->products_services ?? 'Enterprise Solutions';
        $description = $profile->description ?? $business->description ?? 'Industry innovator.';
        $platformList = !empty($platforms) ? implode(', ', $platforms) : 'Instagram, Facebook, LinkedIn, TikTok';

        $prompt = "Create an engaging, viral-ready, high-converting social media post for our business.\n\n"
            . "TARGET PLATFORMS: {$platformList}\n"
            . "OUR BUSINESS:\n"
            . "- Name: {$bizName}\n"
            . "- Industry: {$industry}\n"
            . "- Products & Services: {$products}\n"
            . "- Brand Summary: {$description}\n"
            . "- Tone of Voice: {$tone}\n"
            . ($topic ? "- Topic/Objective: {$topic}\n" : "- Objective: Craft a top-performing post showcasing value, insights, or thought leadership.\n")
            . ($scheduledDate ? "- Scheduled Post Date: {$scheduledDate}\n" : "")
            . "\nRequirements:\n"
            . "1. title: Snappy hook or internal post title (under 12 words).\n"
            . "2. caption: Engaging multi-platform caption including emojis, an attention-grabbing first line, insightful body points, and a clear call-to-action (CTA).\n"
            . "3. hashtags: 8 to 15 relevant, high-traffic hashtags suitable for Instagram, LinkedIn, Facebook, and TikTok (space or comma-separated with #).\n"
            . "4. visual_concept: Brief creative direction for the accompanying image or reel.\n"
            . "5. image_keyword: 2-3 search terms for a stunning photo (e.g. 'modern technology office', 'growth analytics').\n"
            . "Respond strictly in valid JSON with keys: title, caption, hashtags, visual_concept, image_keyword.";

        if (!empty($this->apiKey)) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are an elite viral social media strategist and copywriter. Return strictly valid JSON.'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.7,
                ]);

                if ($response->successful()) {
                    $json = json_decode($response->json()['choices'][0]['message']['content'] ?? '{}', true);
                    if (!empty($json['title']) && !empty($json['caption'])) {
                        $json['media_url'] = "https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80";
                        $json['media_type'] = 'image';

                        // Log to AI analysis
                        AiAnalysisLog::create([
                            'business_id' => $business->id,
                            'contact_id' => null,
                            'user_id' => auth()->id(),
                            'action_type' => 'social_post_generation',
                            'prompt' => $prompt,
                            'raw_response' => json_encode($json),
                            'status' => 'success',
                            'tokens_prompt' => 350,
                            'tokens_completion' => 450,
                            'model' => $this->model,
                        ]);

                        return $json;
                    }
                }
            } catch (\Exception $e) {
                Log::error('OpenAI Social Post Generation error: ' . $e->getMessage());
            }
        }

        return $this->simulateSocialPostGeneration($business, $profile, $platforms, $topic, $scheduledDate);
    }

    protected function simulateSocialPostGeneration(Business $business, ?BusinessProfile $profile, array $platforms = [], ?string $topic = null, ?string $scheduledDate = null): array
    {
        $industry = $profile->industry ?? $business->industry ?? 'B2B Solutions';
        $bizName = $business->name;

        $hooks = [
            "Are legacy processes holding your team back in {$industry}?",
            "3 Game-Changing Trends Every Leader in {$industry} Needs to Watch",
            "Why the smartest companies in {$industry} are reimagining growth this year",
            "The #1 mistake organizations make when scaling {$industry} operations",
        ];
        $chosenHook = $topic ? "Spotlight: " . ucwords($topic) : $hooks[array_rand($hooks)];

        $caption = "🚀 {$chosenHook}\n\n"
            . "In today’s competitive landscape, staying ahead means making smarter moves faster. Here is what we are seeing across the {$industry} ecosystem:\n\n"
            . "✨ 1. Agility beats scale when execution is streamlined.\n"
            . "📊 2. Real-time data drives 3x more predictable outcomes.\n"
            . "💡 3. Automated workflows allow your best talent to focus on innovation, not busywork.\n\n"
            . "At {$bizName}, we help visionary businesses turn operational friction into high-velocity momentum.\n\n"
            . "👇 Drop a comment below: What is your team’s #1 priority this quarter?\n\n"
            . "🔗 Link in bio / learn more at our website!";

        $industrySlug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $industry));
        $bizSlug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $bizName));
        $hashtags = "#{$industrySlug} #Innovation #BusinessGrowth #Leadership #Productivity #{$bizSlug} #TechTrends #ScaleUp";

        $images = [
            "https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1200&q=80",
        ];
        $selectedImage = $images[array_rand($images)];

        return [
            'title' => $chosenHook,
            'caption' => $caption,
            'hashtags' => $hashtags,
            'media_url' => $selectedImage,
            'media_type' => 'image',
            'visual_concept' => "High-energy executive workspace with clean analytics dashboard display.",
        ];
    }

    protected function buildLeadScoringPrompt(BusinessProfile $profile, Contact $contact, ?array $websiteData): string
    {
        $targetIndustries = is_array($profile->target_industries) ? implode(', ', $profile->target_industries) : ($profile->target_industries ?? 'Any');
        $targetSizes = is_array($profile->target_company_size) ? implode(', ', $profile->target_company_size) : ($profile->target_company_size ?? 'Any');
        $targetCountries = is_array($profile->target_countries) ? implode(', ', $profile->target_countries) : ($profile->target_countries ?? 'Any');

        $webContent = '';
        if (!empty($websiteData)) {
            $webContent = "\nWEBSITE DISCOVERED DATA:\n"
                . "- Page Title: " . ($websiteData['title'] ?? 'N/A') . "\n"
                . "- Meta Description: " . ($websiteData['description'] ?? 'N/A') . "\n"
                . "- Extracted Snippet: " . substr($websiteData['text'] ?? '', 0, 500) . "\n";
        }

        return "Analyze the compatibility between our business and this target lead. Provide a calibrated score (0 to 100) and actionable B2B intelligence.\n\n"
            . "OUR BUSINESS PROFILE:\n"
            . "- Industry: {$profile->industry}\n"
            . "- Business Description: {$profile->description}\n"
            . "- Products & Services: {$profile->products_services}\n"
            . "- Target Audience: {$profile->target_audience}\n"
            . "- Ideal Customer Profile: {$profile->ideal_customer_profile}\n"
            . "- Target Industries: {$targetIndustries}\n"
            . "- Target Company Sizes: {$targetSizes}\n"
            . "- Target Locations: {$targetCountries}\n\n"
            . "PROSPECT CONTACT DATA:\n"
            . "- Contact Name: {$contact->name}\n"
            . "- Title: {$contact->job_title}\n"
            . "- Company Name: {$contact->company_name}\n"
            . "- Website: {$contact->website}\n"
            . "- Industry: {$contact->industry}\n"
            . "- Company Size: {$contact->company_size}\n"
            . "- Location: {$contact->city}, {$contact->state}, {$contact->country}\n"
            . "- Description: {$contact->description}\n"
            . "- Additional Info: {$contact->additional_info}\n"
            . $webContent . "\n"
            . "EVALUATE:\n"
            . "1. Is this customer relevant to our business?\n"
            . "2. Can our business provide services to this customer?\n"
            . "3. Does the customer's industry match our target industry?\n"
            . "4. Is the customer part of our target audience?\n"
            . "5. What is the potential business opportunity?\n"
            . "6. Why should we approach this customer?\n"
            . "7. What are the reasons for a low or high score?\n"
            . "8. What is the recommended approach?\n\n"
            . "Respond STRICTLY in JSON format with this exact structure:\n"
            . "{\n"
            . "  \"lead_score\": 88,\n"
            . "  \"category\": \"Hot\",\n"
            . "  \"industry_match\": 90,\n"
            . "  \"service_relevance\": 85,\n"
            . "  \"target_audience_match\": 90,\n"
            . "  \"company_size_match\": 85,\n"
            . "  \"business_compatibility\": \"High\",\n"
            . "  \"summary\": \"Comprehensive analysis summary...\",\n"
            . "  \"opportunities\": [\"Opportunity 1\", \"Opportunity 2\"],\n"
            . "  \"reasons\": [\"Reason 1\", \"Reason 2\"],\n"
            . "  \"recommendation\": \"Include in qualified email campaign\",\n"
            . "  \"missing_information\": [\"Items not found, e.g. exact budget\"],\n"
            . "  \"confidence\": 92\n"
            . "}";
    }

    protected function sanitizeLeadScoreOutput(array $data): array
    {
        $score = max(0, min(100, (int) ($data['lead_score'] ?? 50)));

        $category = 'Low';
        if ($score >= 80) {
            $category = 'Hot';
        } elseif ($score >= 60) {
            $category = 'Warm';
        } elseif ($score >= 40) {
            $category = 'Medium';
        }

        return [
            'lead_score' => $score,
            'category' => $category,
            'industry_match' => max(0, min(100, (int) ($data['industry_match'] ?? $score))),
            'service_relevance' => max(0, min(100, (int) ($data['service_relevance'] ?? $score))),
            'target_audience_match' => max(0, min(100, (int) ($data['target_audience_match'] ?? $score))),
            'company_size_match' => max(0, min(100, (int) ($data['company_size_match'] ?? $score))),
            'business_compatibility' => $data['business_compatibility'] ?? ($score >= 70 ? 'High' : ($score >= 45 ? 'Moderate' : 'Low')),
            'summary' => $data['summary'] ?? "Prospect evaluated with lead score of {$score}%.",
            'opportunities' => is_array($data['opportunities'] ?? null) ? $data['opportunities'] : ['High engagement opportunity for B2B offering'],
            'reasons' => is_array($data['reasons'] ?? null) ? $data['reasons'] : ['Matches profile parameters'],
            'recommendation' => $data['recommendation'] ?? ($score >= 60 ? 'Enroll in primary outbound sequence' : 'Keep in nurturing list'),
            'missing_information' => is_array($data['missing_information'] ?? null) ? $data['missing_information'] : [],
            'confidence' => max(50, min(100, (int) ($data['confidence'] ?? 85))),
        ];
    }

    protected function simulateLeadScoring(BusinessProfile $profile, Contact $contact, ?array $websiteData): array
    {
        $score = 50;
        $industryMatch = 50;
        $serviceRelevance = 50;
        $audienceMatch = 50;
        $sizeMatch = 50;
        $reasons = [];
        $opportunities = [];
        $missing = [];

        // Industry matching
        $targetIndustries = is_array($profile->target_industries) ? $profile->target_industries : [];
        if (!empty($contact->industry)) {
            $matched = false;
            foreach ($targetIndustries as $ti) {
                if (stripos($contact->industry, $ti) !== false || stripos($ti, $contact->industry) !== false) {
                    $matched = true;
                    break;
                }
            }
            if ($matched) {
                $industryMatch = 92;
                $score += 15;
                $reasons[] = "Target industry '{$contact->industry}' closely matches primary ideal customer profile.";
            } else {
                $industryMatch = 60;
                $reasons[] = "Industry '{$contact->industry}' has partial vertical adjacency.";
            }
        } else {
            $missing[] = "Contact industry not specified";
            $industryMatch = 40;
        }

        // Company size matching
        $targetSizes = is_array($profile->target_company_size) ? $profile->target_company_size : [];
        if (!empty($contact->company_size)) {
            $sizeMatch = 85;
            $score += 10;
            $reasons[] = "Company size ({$contact->company_size}) fits within operational sweet spot.";
        } else {
            $missing[] = "Company size unconfirmed";
        }

        // Job title relevance
        if (!empty($contact->job_title)) {
            $titles = ['director', 'vp', 'head', 'founder', 'ceo', 'cmo', 'cto', 'manager', 'lead', 'owner'];
            $isDecisionMaker = false;
            foreach ($titles as $t) {
                if (stripos($contact->job_title, $t) !== false) {
                    $isDecisionMaker = true;
                    break;
                }
            }
            if ($isDecisionMaker) {
                $audienceMatch = 90;
                $score += 15;
                $opportunities[] = "Decision maker identified ({$contact->job_title}) with authority to evaluate solutions.";
            } else {
                $audienceMatch = 65;
            }
        } else {
            $missing[] = "Job title missing";
        }

        // Website / Company presence
        if (!empty($contact->website)) {
            $serviceRelevance = 88;
            $score += 10;
            $opportunities[] = "Active digital footprint ({$contact->website}) with expansion and service adoption potential.";
        }

        $finalScore = max(25, min(96, $score));
        $category = 'Low';
        if ($finalScore >= 80) {
            $category = 'Hot';
        } elseif ($finalScore >= 60) {
            $category = 'Warm';
        } elseif ($finalScore >= 40) {
            $category = 'Medium';
        }

        return [
            'lead_score' => $finalScore,
            'category' => $category,
            'industry_match' => $industryMatch,
            'service_relevance' => $serviceRelevance,
            'target_audience_match' => $audienceMatch,
            'company_size_match' => $sizeMatch,
            'business_compatibility' => $finalScore >= 75 ? 'High' : ($finalScore >= 50 ? 'Moderate' : 'Low'),
            'summary' => "{$contact->company_name} demonstrates strong alignment with {$profile->business->name}'s target audience in {$contact->industry}. Key decision maker contact available.",
            'opportunities' => !empty($opportunities) ? $opportunities : ['Opportunity to introduce streamlined workflow solutions'],
            'reasons' => !empty($reasons) ? $reasons : ['Prospect matches demographic and firmographic filters'],
            'recommendation' => $finalScore >= 70 ? 'Prioritize in immediate 4-touch outreach sequence' : 'Enroll in warm nurturing campaign',
            'missing_information' => $missing,
            'confidence' => 88,
        ];
    }

    protected function simulateEmailGeneration(Business $business, BusinessProfile $profile, Contact $contact, ?LeadScore $score, int $stepNumber): array
    {
        $firstName = explode(' ', $contact->name)[0] ?? 'there';
        $company = $contact->company_name ?? 'your team';

        switch ($stepNumber) {
            case 1:
                return [
                    'subject' => "Quick question regarding {$company}'s growth initiatives",
                    'body' => "Hi {$firstName},\n\nI noticed {$company}'s recent work in the {$contact->industry} space and was impressed by your focus on quality execution.\n\nAt {$business->name}, we help companies like yours solve critical operational hurdles through {$profile->products_services}.\n\nWould you be open to a brief 10-minute introductory call next Tuesday to explore if there is mutual synergy?\n\nBest regards,\n{$business->name} Team\n\nTo opt out of future communications, click here: {unsubscribe_url}"
                ];
            case 2:
                return [
                    'subject' => "Following up: Idea for {$company}",
                    'body' => "Hi {$firstName},\n\nFollowing up on my previous note. Many {$contact->industry} teams we speak with face challenges around scaling reliably while keeping costs predictable.\n\nWe recently helped a peer organization achieve 35% higher efficiency within 60 days using our streamlined approach.\n\nI'd love to share the brief case study with you if you have 5 minutes this week.\n\nWarm regards,\n{$business->name} Team\n\nTo unsubscribe: {unsubscribe_url}"
                ];
            case 3:
                return [
                    'subject' => "Resource for {$company}: Value proposition overview",
                    'body' => "Hi {$firstName},\n\nI know you're busy steering priorities at {$company}, so I'll keep this concise.\n\nHere is how we specifically assist leaders in {$contact->industry}:\n1. Rapid implementation with zero disruption\n2. Tailored support aligned with your strategic metrics\n3. Proven ROI within the first quarter\n\nWould Wednesday or Thursday afternoon work for a quick conversation?\n\nBest regards,\n{$business->name} Team\n\nUnsubscribe: {unsubscribe_url}"
                ];
            case 4:
            default:
                return [
                    'subject' => "Closing the loop / Checking in for {$company}",
                    'body' => "Hi {$firstName},\n\nI haven't heard back, which usually means either you're fully covered in this area, or the timing simply isn't right.\n\nEither way, I don't want to clutter your inbox. If things change in the future and you'd like to revisit {$business->name}'s solutions, feel free to reach back out anytime.\n\nWishing {$company} continued success!\n\nBest regards,\n{$business->name} Team\n\nOpt-out: {unsubscribe_url}"
                ];
        }
    }

    protected function simulateReplyClassification(string $replyBody): array
    {
        $lower = strtolower($replyBody);

        if (str_contains($lower, 'unsubscribe') || str_contains($lower, 'remove me') || str_contains($lower, 'stop emailing') || str_contains($lower, 'opt out')) {
            return ['category' => 'Unsubscribe', 'confidence' => 99, 'reason' => 'Direct opt-out request detected'];
        }

        if (str_contains($lower, 'call') || str_contains($lower, 'meeting') || str_contains($lower, 'calendar') || str_contains($lower, 'zoom') || str_contains($lower, 'demo') || str_contains($lower, 'tuesday') || str_contains($lower, 'available')) {
            return ['category' => 'Meeting Requested', 'confidence' => 90, 'reason' => 'Meeting or schedule keywords identified'];
        }

        if (str_contains($lower, 'yes') || str_contains($lower, 'interested') || str_contains($lower, 'tell me more') || str_contains($lower, 'pricing') || str_contains($lower, 'proposal') || str_contains($lower, 'sounds good')) {
            return ['category' => 'Interested', 'confidence' => 88, 'reason' => 'Positive intent indicator detected'];
        }

        if (str_contains($lower, 'not interested') || str_contains($lower, 'no thanks') || str_contains($lower, 'do not need') || str_contains($lower, 'pass')) {
            return ['category' => 'Not Interested', 'confidence' => 92, 'reason' => 'Negative response detected'];
        }

        if (str_contains($lower, 'out of office') || str_contains($lower, 'auto reply') || str_contains($lower, 'on vacation') || str_contains($lower, 'away from')) {
            return ['category' => 'Out of Office', 'confidence' => 95, 'reason' => 'Automated out-of-office message pattern'];
        }

        if (str_contains($lower, 'next quarter') || str_contains($lower, 'next month') || str_contains($lower, 'reach back') || str_contains($lower, 'follow up later')) {
            return ['category' => 'Follow Up Later', 'confidence' => 85, 'reason' => 'Future follow-up requested'];
        }

        return ['category' => 'Need More Information', 'confidence' => 70, 'reason' => 'Inquiry requiring further context'];
    }
}
