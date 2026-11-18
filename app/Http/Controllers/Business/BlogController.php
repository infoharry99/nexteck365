<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Blog;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    protected OpenAIService $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    public function index(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $query = Blog::where('business_id', $businessId)->with('author');

        // Filter date-wise
        if ($request->filled('date')) {
            $query->whereDate('published_date', $request->date);
        }

        if ($request->filled('month')) {
            $query->whereMonth('published_date', date('m', strtotime($request->month)))
                  ->whereYear('published_date', date('Y', strtotime($request->month)));
        }

        // Filter by website post status
        if ($request->filled('website_status')) {
            if ($request->website_status === 'posted') {
                $query->where('is_posted_on_website', true);
            } elseif ($request->website_status === 'pending') {
                $query->where('is_posted_on_website', false);
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search title/content
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('seo_keywords', 'like', "%{$search}%");
            });
        }

        $blogs = $query->orderBy('published_date', 'desc')->paginate(15)->withQueryString();

        // Key stats for top cards
        $totalBlogs = Blog::where('business_id', $businessId)->count();
        $postedToWebsite = Blog::where('business_id', $businessId)->where('is_posted_on_website', true)->count();
        $pendingUpload = Blog::where('business_id', $businessId)->where('is_posted_on_website', false)->count();
        $aiGeneratedCount = Blog::where('business_id', $businessId)->where('ai_generated', true)->count();

        // Unique dates for calendar/date filter list
        $activeDates = Blog::where('business_id', $businessId)
            ->selectRaw('published_date, count(*) as count')
            ->groupBy('published_date')
            ->orderBy('published_date', 'desc')
            ->limit(10)
            ->get();

        return view('business.blogs.index', compact(
            'blogs',
            'totalBlogs',
            'postedToWebsite',
            'pendingUpload',
            'aiGeneratedCount',
            'activeDates'
        ));
    }

    public function create(Request $request)
    {
        $defaultDate = $request->query('date', date('Y-m-d'));
        return view('business.blogs.create', compact('defaultDate'));
    }

    public function store(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'published_date' => 'required|date',
            'status' => 'required|in:draft,scheduled,published',
            'is_posted_on_website' => 'nullable|boolean',
            'image_file' => 'nullable|image|max:5120',
            'featured_image_url' => 'nullable|string',
            'seo_keywords' => 'nullable|string|max:255',
            'ai_generated' => 'nullable|boolean',
        ]);

        $featuredImagePath = null;
        if ($request->hasFile('image_file')) {
            $featuredImagePath = $request->file('image_file')->store('blogs', 'public');
        } elseif (!empty($validated['featured_image_url'])) {
            $featuredImagePath = $validated['featured_image_url'];
        }

        $isPosted = $request->boolean('is_posted_on_website');

        $blog = Blog::create([
            'business_id' => $businessId,
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']) . '-' . Str::random(5),
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 160),
            'content' => $validated['content'],
            'featured_image' => $featuredImagePath,
            'published_date' => $validated['published_date'],
            'status' => $validated['status'],
            'is_posted_on_website' => $isPosted,
            'posted_on_website_at' => $isPosted ? now() : null,
            'ai_generated' => $request->boolean('ai_generated'),
            'seo_keywords' => $validated['seo_keywords'] ?? null,
        ]);

        ActivityLog::log("Created blog post: {$blog->title} for date {$blog->published_date->format('Y-m-d')}", Blog::class, $blog->id);

        return redirect()->route('business.blogs.show', $blog->id)
            ->with('success', "Blog post for date {$blog->published_date->format('M d, Y')} saved successfully!");
    }

    public function show($id)
    {
        $businessId = Auth::user()->business_id;
        $blog = Blog::where('business_id', $businessId)->with('author')->findOrFail($id);

        return view('business.blogs.show', compact('blog'));
    }

    public function edit($id)
    {
        $businessId = Auth::user()->business_id;
        $blog = Blog::where('business_id', $businessId)->findOrFail($id);

        return view('business.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $businessId = Auth::user()->business_id;
        $blog = Blog::where('business_id', $businessId)->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'published_date' => 'required|date',
            'status' => 'required|in:draft,scheduled,published',
            'is_posted_on_website' => 'nullable|boolean',
            'image_file' => 'nullable|image|max:5120',
            'featured_image_url' => 'nullable|string',
            'seo_keywords' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image_file')) {
            $blog->featured_image = $request->file('image_file')->store('blogs', 'public');
        } elseif ($request->filled('featured_image_url')) {
            $blog->featured_image = $request->featured_image_url;
        }

        $wasPosted = $blog->is_posted_on_website;
        $isPosted = $request->boolean('is_posted_on_website');

        $blog->title = $validated['title'];
        if (!empty($validated['slug'])) {
            $blog->slug = Str::slug($validated['slug']);
        }
        $blog->excerpt = $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 160);
        $blog->content = $validated['content'];
        $blog->published_date = $validated['published_date'];
        $blog->status = $validated['status'];
        $blog->is_posted_on_website = $isPosted;
        $blog->seo_keywords = $validated['seo_keywords'] ?? null;

        if (!$wasPosted && $isPosted) {
            $blog->posted_on_website_at = now();
        } elseif ($wasPosted && !$isPosted) {
            $blog->posted_on_website_at = null;
        }

        $blog->save();

        ActivityLog::log("Updated blog post: {$blog->title}", Blog::class, $blog->id);

        return redirect()->route('business.blogs.show', $blog->id)
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy($id)
    {
        $businessId = Auth::user()->business_id;
        $blog = Blog::where('business_id', $businessId)->findOrFail($id);
        $title = $blog->title;
        $blog->delete();

        ActivityLog::log("Deleted blog post: {$title}", Blog::class, $id);

        return redirect()->route('business.blogs.index')->with('success', "Blog post '{$title}' removed.");
    }

    public function toggleWebsitePost(Request $request, $id)
    {
        $businessId = Auth::user()->business_id;
        $blog = Blog::where('business_id', $businessId)->findOrFail($id);

        $newStatus = !$blog->is_posted_on_website;
        $blog->update([
            'is_posted_on_website' => $newStatus,
            'posted_on_website_at' => $newStatus ? now() : null,
            'status' => $newStatus ? 'published' : $blog->status,
        ]);

        $message = $newStatus
            ? "Blog marked as 'Uploaded/Posted on Website' successfully!"
            : "Blog marked as 'Pending Upload' to website.";

        ActivityLog::log($message . " ({$blog->title})", Blog::class, $blog->id);

        return back()->with('success', $message);
    }

    public function generateAi(Request $request)
    {
        $business = Auth::user()->business;
        $profile = $business->profile;

        $topic = $request->input('topic');
        $targetDate = $request->input('target_date', date('Y-m-d'));

        $generated = $this->openAIService->generateBlogPost($business, $profile, $topic, $targetDate);

        return response()->json([
            'success' => true,
            'data' => $generated,
        ]);
    }
}
