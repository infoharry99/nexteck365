<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BusinessProfile;
use App\Models\SocialPost;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocialPostController extends Controller
{
    protected OpenAIService $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    public function index(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $query = SocialPost::where('business_id', $businessId)->with('user');

        // Filter date-wise
        if ($request->filled('date')) {
            $query->whereDate('scheduled_date', $request->date);
        }

        if ($request->filled('month')) {
            $query->whereMonth('scheduled_date', date('m', strtotime($request->month)))
                  ->whereYear('scheduled_date', date('Y', strtotime($request->month)));
        }

        // Filter by specific platform
        if ($request->filled('platform')) {
            $platform = strtolower($request->platform);
            $query->whereJsonContains('platforms', $platform);
        }

        // Filter by platform completion status
        if ($request->filled('completion_status')) {
            if ($request->completion_status === 'all_done') {
                $query->where('is_instagram_posted', true)
                      ->where('is_facebook_posted', true)
                      ->where('is_linkedin_posted', true)
                      ->where('is_tiktok_posted', true);
            } elseif ($request->completion_status === 'pending') {
                $query->where(function ($q) {
                    $q->where('is_instagram_posted', false)
                      ->orWhere('is_facebook_posted', false)
                      ->orWhere('is_linkedin_posted', false)
                      ->orWhere('is_tiktok_posted', false);
                });
            }
        }

        // Platform individual status filters
        if ($request->filled('instagram_status')) {
            $query->where('is_instagram_posted', $request->instagram_status === 'done');
        }
        if ($request->filled('facebook_status')) {
            $query->where('is_facebook_posted', $request->facebook_status === 'done');
        }
        if ($request->filled('linkedin_status')) {
            $query->where('is_linkedin_posted', $request->linkedin_status === 'done');
        }
        if ($request->filled('tiktok_status')) {
            $query->where('is_tiktok_posted', $request->tiktok_status === 'done');
        }

        // Filter by workflow status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search in title, caption, hashtags
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('caption', 'like', "%{$search}%")
                  ->orWhere('hashtags', 'like', "%{$search}%");
            });
        }

        $posts = $query->orderBy('scheduled_date', 'desc')->paginate(15)->withQueryString();

        // Aggregated statistics for KPI widgets
        $baseQuery = SocialPost::where('business_id', $businessId);
        $totalPosts = (clone $baseQuery)->count();
        $instagramDone = (clone $baseQuery)->where('is_instagram_posted', true)->count();
        $facebookDone = (clone $baseQuery)->where('is_facebook_posted', true)->count();
        $linkedinDone = (clone $baseQuery)->where('is_linkedin_posted', true)->count();
        $tiktokDone = (clone $baseQuery)->where('is_tiktok_posted', true)->count();

        // Count posts where all selected platforms are completed
        $allDoneCount = (clone $baseQuery)->where('is_instagram_posted', true)
            ->where('is_facebook_posted', true)
            ->where('is_linkedin_posted', true)
            ->where('is_tiktok_posted', true)->count();

        // Distinct scheduled dates for quick date selector
        $activeDates = SocialPost::where('business_id', $businessId)
            ->selectRaw('scheduled_date, count(*) as count')
            ->groupBy('scheduled_date')
            ->orderBy('scheduled_date', 'desc')
            ->limit(10)
            ->get();

        return view('business.social.index', compact(
            'posts',
            'totalPosts',
            'instagramDone',
            'facebookDone',
            'linkedinDone',
            'tiktokDone',
            'allDoneCount',
            'activeDates'
        ));
    }

    public function create(Request $request)
    {
        $defaultDate = $request->query('date', date('Y-m-d'));
        $defaultPlatforms = ['instagram', 'facebook', 'linkedin', 'tiktok'];

        return view('business.social.create', compact('defaultDate', 'defaultPlatforms'));
    }

    public function store(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'caption' => 'required|string',
            'scheduled_date' => 'required|date',
            'media_type' => 'required|in:image,video',
            'platforms' => 'required|array|min:1',
            'platforms.*' => 'in:instagram,facebook,linkedin,tiktok',
            'hashtags' => 'nullable|string',
            'media_file' => 'nullable|file|max:20480',
            'media_url' => 'nullable|string',
            'is_instagram_posted' => 'nullable|boolean',
            'is_facebook_posted' => 'nullable|boolean',
            'is_linkedin_posted' => 'nullable|boolean',
            'is_tiktok_posted' => 'nullable|boolean',
            'status' => 'required|in:draft,scheduled,ready,published',
            'ai_generated' => 'nullable|boolean',
        ]);

        $mediaPath = null;
        if ($request->hasFile('media_file')) {
            $mediaPath = $request->file('media_file')->store('social', 'public');
        } elseif (!empty($validated['media_url'])) {
            $mediaPath = $validated['media_url'];
        }

        $isInsta = $request->boolean('is_instagram_posted');
        $isFb = $request->boolean('is_facebook_posted');
        $isLi = $request->boolean('is_linkedin_posted');
        $isTt = $request->boolean('is_tiktok_posted');

        $post = SocialPost::create([
            'business_id' => $businessId,
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'caption' => $validated['caption'],
            'scheduled_date' => $validated['scheduled_date'],
            'media_type' => $validated['media_type'],
            'media_url' => $mediaPath,
            'platforms' => $validated['platforms'],
            'hashtags' => $validated['hashtags'] ?? null,
            'status' => $validated['status'],
            'is_instagram_posted' => $isInsta,
            'instagram_posted_at' => $isInsta ? now() : null,
            'is_facebook_posted' => $isFb,
            'facebook_posted_at' => $isFb ? now() : null,
            'is_linkedin_posted' => $isLi,
            'linkedin_posted_at' => $isLi ? now() : null,
            'is_tiktok_posted' => $isTt,
            'tiktok_posted_at' => $isTt ? now() : null,
            'ai_generated' => $request->boolean('ai_generated'),
        ]);

        ActivityLog::log("Created social media post: '{$post->title}' for date {$post->scheduled_date->format('Y-m-d')}", SocialPost::class, $post->id);

        return redirect()->route('business.social-posts.show', $post->id)
            ->with('success', "Social media post for {$post->scheduled_date->format('M d, Y')} saved successfully!");
    }

    public function show($id)
    {
        $businessId = Auth::user()->business_id;
        $post = SocialPost::where('business_id', $businessId)->with('user')->findOrFail($id);

        return view('business.social.show', compact('post'));
    }

    public function edit($id)
    {
        $businessId = Auth::user()->business_id;
        $post = SocialPost::where('business_id', $businessId)->findOrFail($id);

        return view('business.social.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $businessId = Auth::user()->business_id;
        $post = SocialPost::where('business_id', $businessId)->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'caption' => 'required|string',
            'scheduled_date' => 'required|date',
            'media_type' => 'required|in:image,video',
            'platforms' => 'required|array|min:1',
            'platforms.*' => 'in:instagram,facebook,linkedin,tiktok',
            'hashtags' => 'nullable|string',
            'media_file' => 'nullable|file|max:20480',
            'media_url' => 'nullable|string',
            'is_instagram_posted' => 'nullable|boolean',
            'is_facebook_posted' => 'nullable|boolean',
            'is_linkedin_posted' => 'nullable|boolean',
            'is_tiktok_posted' => 'nullable|boolean',
            'status' => 'required|in:draft,scheduled,ready,published',
        ]);

        if ($request->hasFile('media_file')) {
            $post->media_url = $request->file('media_file')->store('social', 'public');
        } elseif ($request->filled('media_url')) {
            $post->media_url = $request->media_url;
        }

        $wasInsta = $post->is_instagram_posted;
        $nowInsta = $request->boolean('is_instagram_posted');
        $post->is_instagram_posted = $nowInsta;
        if (!$wasInsta && $nowInsta) {
            $post->instagram_posted_at = now();
        } elseif (!$nowInsta) {
            $post->instagram_posted_at = null;
        }

        $wasFb = $post->is_facebook_posted;
        $nowFb = $request->boolean('is_facebook_posted');
        $post->is_facebook_posted = $nowFb;
        if (!$wasFb && $nowFb) {
            $post->facebook_posted_at = now();
        } elseif (!$nowFb) {
            $post->facebook_posted_at = null;
        }

        $wasLi = $post->is_linkedin_posted;
        $nowLi = $request->boolean('is_linkedin_posted');
        $post->is_linkedin_posted = $nowLi;
        if (!$wasLi && $nowLi) {
            $post->linkedin_posted_at = now();
        } elseif (!$nowLi) {
            $post->linkedin_posted_at = null;
        }

        $wasTt = $post->is_tiktok_posted;
        $nowTt = $request->boolean('is_tiktok_posted');
        $post->is_tiktok_posted = $nowTt;
        if (!$wasTt && $nowTt) {
            $post->tiktok_posted_at = now();
        } elseif (!$nowTt) {
            $post->tiktok_posted_at = null;
        }

        $post->title = $validated['title'];
        $post->caption = $validated['caption'];
        $post->scheduled_date = $validated['scheduled_date'];
        $post->media_type = $validated['media_type'];
        $post->platforms = $validated['platforms'];
        $post->hashtags = $validated['hashtags'] ?? null;
        $post->status = $validated['status'];
        $post->save();

        ActivityLog::log("Updated social post: '{$post->title}'", SocialPost::class, $post->id);

        return redirect()->route('business.social-posts.show', $post->id)
            ->with('success', 'Social post updated successfully!');
    }

    public function destroy($id)
    {
        $businessId = Auth::user()->business_id;
        $post = SocialPost::where('business_id', $businessId)->findOrFail($id);

        $title = $post->title;
        $post->delete();

        ActivityLog::log("Deleted social media post: '{$title}'", SocialPost::class, $id);

        return redirect()->route('business.social-posts.index')
            ->with('success', "Social media post '{$title}' deleted successfully.");
    }

    /**
     * Quick toggle for marking a single platform as posted or pending.
     */
    public function togglePlatformDone(Request $request, $id, string $platform)
    {
        $businessId = Auth::user()->business_id;
        $post = SocialPost::where('business_id', $businessId)->findOrFail($id);

        $platform = strtolower($platform);
        $validPlatforms = ['instagram', 'facebook', 'linkedin', 'tiktok', 'all'];

        if (!in_array($platform, $validPlatforms)) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Invalid platform'], 422);
            }
            return back()->with('error', 'Invalid platform specified.');
        }

        if ($platform === 'all') {
            $targetState = $request->has('state') ? $request->boolean('state') : !$post->allPlatformsDone();
            $now = $targetState ? now() : null;

            $post->is_instagram_posted = $targetState;
            $post->instagram_posted_at = $now;
            $post->is_facebook_posted = $targetState;
            $post->facebook_posted_at = $now;
            $post->is_linkedin_posted = $targetState;
            $post->linkedin_posted_at = $now;
            $post->is_tiktok_posted = $targetState;
            $post->tiktok_posted_at = $now;
            $post->status = $targetState ? 'published' : 'scheduled';
            $post->save();

            $msg = $targetState ? "Marked all platforms as posted for '{$post->title}'" : "Reset all platforms to pending for '{$post->title}'";
            ActivityLog::log($msg, SocialPost::class, $post->id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'all_done' => $targetState,
                    'completed_count' => $post->completedPlatformCount(),
                    'post' => $post,
                ]);
            }
            return back()->with('success', $msg);
        }

        // Handle individual platform toggle
        $isPostedField = "is_{$platform}_posted";
        $postedAtField = "{$platform}_posted_at";

        $currentState = (bool) $post->{$isPostedField};
        $newState = $request->has('state') ? $request->boolean('state') : !$currentState;

        $post->{$isPostedField} = $newState;
        $post->{$postedAtField} = $newState ? now() : null;

        // If all selected platforms are now done, we can update status to published
        if ($post->allPlatformsDone()) {
            $post->status = 'published';
        }

        $post->save();

        $platformDisplay = ucfirst($platform);
        $msg = $newState ? "Marked {$platformDisplay} as posted!" : "Marked {$platformDisplay} as pending.";
        ActivityLog::log("Updated {$platformDisplay} status for '{$post->title}' to " . ($newState ? 'Done' : 'Pending'), SocialPost::class, $post->id);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'platform' => $platform,
                'is_posted' => $newState,
                'posted_at' => $post->{$postedAtField}?->format('M d, Y H:i'),
                'completed_count' => $post->completedPlatformCount(),
                'all_done' => $post->allPlatformsDone(),
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * AJAX endpoint to generate social post copy and creative visual via OpenAI.
     */
    public function generateAi(Request $request)
    {
        $user = Auth::user();
        $business = $user->business;
        $profile = BusinessProfile::where('business_id', $business->id)->first();

        $request->validate([
            'topic' => 'nullable|string|max:255',
            'scheduled_date' => 'nullable|date',
            'tone' => 'nullable|string|in:professional,engaging,casual,thought_leadership,promotional',
            'platforms' => 'nullable|array',
            'platforms.*' => 'in:instagram,facebook,linkedin,tiktok',
        ]);

        $platforms = $request->input('platforms', ['instagram', 'facebook', 'linkedin', 'tiktok']);
        $topic = $request->input('topic');
        $date = $request->input('scheduled_date', date('Y-m-d'));
        $tone = $request->input('tone', 'engaging');

        try {
            $generated = $this->openAIService->generateSocialPost(
                $business,
                $profile,
                $platforms,
                $topic,
                $date,
                $tone
            );

            return response()->json([
                'status' => 'success',
                'data' => $generated,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate social media post: ' . $e->getMessage(),
            ], 500);
        }
    }
}
