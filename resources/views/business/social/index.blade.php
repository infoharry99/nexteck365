@extends('layouts.business')

@section('title', 'Social Media Daily Planner')

@section('content')
<!-- Header Row -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-share-fill text-primary me-2"></i>Daily Social Media Planner</h4>
        <p class="text-secondary small mb-0">Plan, generate with AI, and track daily posts across Instagram, Facebook, LinkedIn, and TikTok date-wise.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('business.social-posts.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Create Daily Post
        </a>
    </div>
</div>

<!-- Summary Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-2">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Total Posts</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalPosts }}</h3>
                    <small class="text-muted">Calendar items</small>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-3">
                    <i class="bi bi-calendar3 fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Instagram Metric -->
    <div class="col-sm-6 col-xl-2">
        <div class="card stat-card p-3 border-start border-4" style="border-color: #E1306C !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Instagram</span>
                    <h3 class="fw-bold mb-0" style="color: #E1306C;">{{ $instagramDone }}</h3>
                    <small class="text-muted"><i class="bi bi-check-circle-fill text-success"></i> Posted</small>
                </div>
                <div class="p-2 rounded-3" style="background-color: rgba(225, 48, 108, 0.1); color: #E1306C;">
                    <i class="bi bi-instagram fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Facebook Metric -->
    <div class="col-sm-6 col-xl-2">
        <div class="card stat-card p-3 border-start border-4" style="border-color: #1877F2 !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Facebook</span>
                    <h3 class="fw-bold mb-0" style="color: #1877F2;">{{ $facebookDone }}</h3>
                    <small class="text-muted"><i class="bi bi-check-circle-fill text-success"></i> Posted</small>
                </div>
                <div class="p-2 rounded-3" style="background-color: rgba(24, 119, 242, 0.1); color: #1877F2;">
                    <i class="bi bi-facebook fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- LinkedIn Metric -->
    <div class="col-sm-6 col-xl-2">
        <div class="card stat-card p-3 border-start border-4" style="border-color: #0A66C2 !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">LinkedIn</span>
                    <h3 class="fw-bold mb-0" style="color: #0A66C2;">{{ $linkedinDone }}</h3>
                    <small class="text-muted"><i class="bi bi-check-circle-fill text-success"></i> Posted</small>
                </div>
                <div class="p-2 rounded-3" style="background-color: rgba(10, 102, 194, 0.1); color: #0A66C2;">
                    <i class="bi bi-linkedin fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TikTok Metric -->
    <div class="col-sm-6 col-xl-2">
        <div class="card stat-card p-3 border-start border-4" style="border-color: #000000 !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">TikTok</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $tiktokDone }}</h3>
                    <small class="text-muted"><i class="bi bi-check-circle-fill text-success"></i> Posted</small>
                </div>
                <div class="p-2 rounded-3 bg-dark text-white">
                    <i class="bi bi-tiktok fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- All Done Metric -->
    <div class="col-sm-6 col-xl-2">
        <div class="card stat-card p-3 border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">All Done</span>
                    <h3 class="fw-bold mb-0 text-success">{{ $allDoneCount }}</h3>
                    <small class="text-success fw-semibold"><i class="bi bi-check-all"></i> 100% Complete</small>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-2 rounded-3">
                    <i class="bi bi-check2-all fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters Bar -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('business.social-posts.index') }}" class="row g-2 align-items-center">
            <!-- Scheduled Date Filter -->
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i> Date</span>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
            </div>

            <!-- Platform Filter -->
            <div class="col-md-2">
                <select name="platform" class="form-select form-select-sm">
                    <option value="">All Platforms</option>
                    <option value="instagram" {{ request('platform') == 'instagram' ? 'selected' : '' }}>Instagram</option>
                    <option value="facebook" {{ request('platform') == 'facebook' ? 'selected' : '' }}>Facebook</option>
                    <option value="linkedin" {{ request('platform') == 'linkedin' ? 'selected' : '' }}>LinkedIn</option>
                    <option value="tiktok" {{ request('platform') == 'tiktok' ? 'selected' : '' }}>TikTok</option>
                </select>
            </div>

            <!-- Completion Status -->
            <div class="col-md-2">
                <select name="completion_status" class="form-select form-select-sm">
                    <option value="">Any Status</option>
                    <option value="all_done" {{ request('completion_status') == 'all_done' ? 'selected' : '' }}>All Platforms Done</option>
                    <option value="pending" {{ request('completion_status') == 'pending' ? 'selected' : '' }}>Needs Posting</option>
                </select>
            </div>

            <!-- Search Keyword -->
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search caption, title, #tag..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </div>

            <!-- Clear / Filter Buttons -->
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                @if(request()->hasAny(['date', 'platform', 'completion_status', 'search']))
                    <a href="{{ route('business.social-posts.index') }}" class="btn btn-light btn-sm text-secondary" title="Reset Filters"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>

        <!-- Quick Date Chips -->
        @if($activeDates->isNotEmpty())
            <div class="d-flex flex-wrap align-items-center gap-1 mt-3 pt-2 border-top">
                <span class="text-secondary small me-2"><i class="bi bi-calendar-check me-1"></i>Quick Dates:</span>
                <a href="{{ route('business.social-posts.index', ['date' => date('Y-m-d')]) }}"
                   class="badge text-decoration-none {{ request('date') == date('Y-m-d') ? 'bg-primary text-white' : 'bg-light text-dark border' }}">
                   Today ({{ date('M d') }})
                </a>
                @foreach($activeDates->take(6) as $ad)
                    @php $d = \Carbon\Carbon::parse($ad->scheduled_date)->format('Y-m-d'); @endphp
                    @if($d !== date('Y-m-d'))
                        <a href="{{ route('business.social-posts.index', ['date' => $d]) }}"
                           class="badge text-decoration-none {{ request('date') == $d ? 'bg-primary text-white' : 'bg-light text-dark border' }}">
                           {{ \Carbon\Carbon::parse($ad->scheduled_date)->format('M d') }} ({{ $ad->count }})
                        </a>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Social Media Posts Table -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        @if($posts->isEmpty())
            <div class="text-center py-5">
                <div class="bg-primary bg-opacity-10 text-primary d-inline-flex p-3 rounded-circle mb-3">
                    <i class="bi bi-share-fill fs-1"></i>
                </div>
                <h5 class="fw-bold">No social media posts found</h5>
                <p class="text-muted small mb-3">Create your first daily post or use AI to generate engaging content for Instagram, Facebook, LinkedIn, and TikTok.</p>
                <a href="{{ route('business.social-posts.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Create Post for Today
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 130px;">Scheduled Date</th>
                            <th style="min-width: 280px;">Creative & Hook</th>
                            <th style="min-width: 320px;">Platform Posting Status (Mark Done)</th>
                            <th style="width: 110px;">Status</th>
                            <th class="text-end pe-3" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            <tr>
                                <!-- Date Column -->
                                <td class="ps-3">
                                    <div class="fw-bold text-dark">
                                        {{ $post->scheduled_date->format('M d, Y') }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $post->scheduled_date->format('l') }}
                                        @if($post->scheduled_date->isToday())
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" style="font-size: 0.65rem;">TODAY</span>
                                        @endif
                                    </small>
                                </td>

                                <!-- Creative & Caption Preview -->
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <!-- Thumbnail -->
                                        @if($post->media_url)
                                            <img src="{{ Str::startsWith($post->media_url, 'http') ? $post->media_url : asset('storage/' . $post->media_url) }}"
                                                 alt="Creative" class="rounded-2 object-fit-cover shadow-sm flex-shrink-0"
                                                 style="width: 52px; height: 52px;">
                                        @else
                                            <div class="bg-light border rounded-2 d-flex align-items-center justify-content-center text-muted shadow-sm flex-shrink-0"
                                                 style="width: 52px; height: 52px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif

                                        <div class="overflow-hidden">
                                            <a href="{{ route('business.social-posts.show', $post->id) }}" class="fw-bold text-dark text-decoration-none d-block text-truncate" title="{{ $post->title }}">
                                                {{ $post->title }}
                                            </a>
                                            <p class="text-secondary small mb-1 text-truncate" style="max-width: 340px;">
                                                {{ Str::limit(strip_tags($post->caption), 80) }}
                                            </p>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($post->ai_generated)
                                                    <span class="badge bg-purple-subtle text-purple small border" style="font-size: 0.65rem; background-color: #f3e8ff; color: #7e22ce;">
                                                        <i class="bi bi-stars"></i> AI Generated
                                                    </span>
                                                @endif
                                                @if($post->hashtags)
                                                    <span class="text-muted small text-truncate" style="max-width: 200px; font-size: 0.72rem;">
                                                        <i class="bi bi-hash"></i>{{ Str::limit($post->hashtags, 30) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Platform Specific "Mark Done" Interactive Switches/Buttons -->
                                <td>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <!-- Instagram Status Button -->
                                        @if($post->isPlatformSelected('instagram'))
                                            <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'instagram']) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-sm py-1 px-2 d-flex align-items-center gap-1 rounded-pill {{ $post->is_instagram_posted ? 'btn-success text-white shadow-sm' : 'btn-outline-secondary bg-light' }}"
                                                        title="{{ $post->is_instagram_posted ? 'Instagram Done on ' . ($post->instagram_posted_at?->format('M d, H:i') ?? 'N/A') . ' - Click to unmark' : 'Click to mark Instagram as Done' }}">
                                                    <i class="bi bi-instagram" style="{{ $post->is_instagram_posted ? '' : 'color: #E1306C;' }}"></i>
                                                    <span style="font-size: 0.75rem;">
                                                        @if($post->is_instagram_posted)
                                                            <i class="bi bi-check-lg"></i> Insta Done
                                                        @else
                                                            Insta
                                                        @endif
                                                    </span>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Facebook Status Button -->
                                        @if($post->isPlatformSelected('facebook'))
                                            <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'facebook']) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-sm py-1 px-2 d-flex align-items-center gap-1 rounded-pill {{ $post->is_facebook_posted ? 'btn-success text-white shadow-sm' : 'btn-outline-secondary bg-light' }}"
                                                        title="{{ $post->is_facebook_posted ? 'Facebook Done on ' . ($post->facebook_posted_at?->format('M d, H:i') ?? 'N/A') . ' - Click to unmark' : 'Click to mark Facebook as Done' }}">
                                                    <i class="bi bi-facebook" style="{{ $post->is_facebook_posted ? '' : 'color: #1877F2;' }}"></i>
                                                    <span style="font-size: 0.75rem;">
                                                        @if($post->is_facebook_posted)
                                                            <i class="bi bi-check-lg"></i> FB Done
                                                        @else
                                                            FB
                                                        @endif
                                                    </span>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- LinkedIn Status Button -->
                                        @if($post->isPlatformSelected('linkedin'))
                                            <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'linkedin']) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-sm py-1 px-2 d-flex align-items-center gap-1 rounded-pill {{ $post->is_linkedin_posted ? 'btn-success text-white shadow-sm' : 'btn-outline-secondary bg-light' }}"
                                                        title="{{ $post->is_linkedin_posted ? 'LinkedIn Done on ' . ($post->linkedin_posted_at?->format('M d, H:i') ?? 'N/A') . ' - Click to unmark' : 'Click to mark LinkedIn as Done' }}">
                                                    <i class="bi bi-linkedin" style="{{ $post->is_linkedin_posted ? '' : 'color: #0A66C2;' }}"></i>
                                                    <span style="font-size: 0.75rem;">
                                                        @if($post->is_linkedin_posted)
                                                            <i class="bi bi-check-lg"></i> LinkedIn Done
                                                        @else
                                                            LinkedIn
                                                        @endif
                                                    </span>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- TikTok Status Button -->
                                        @if($post->isPlatformSelected('tiktok'))
                                            <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'tiktok']) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-sm py-1 px-2 d-flex align-items-center gap-1 rounded-pill {{ $post->is_tiktok_posted ? 'btn-success text-white shadow-sm' : 'btn-outline-secondary bg-light' }}"
                                                        title="{{ $post->is_tiktok_posted ? 'TikTok Done on ' . ($post->tiktok_posted_at?->format('M d, H:i') ?? 'N/A') . ' - Click to unmark' : 'Click to mark TikTok as Done' }}">
                                                    <i class="bi bi-tiktok text-dark"></i>
                                                    <span style="font-size: 0.75rem;">
                                                        @if($post->is_tiktok_posted)
                                                            <i class="bi bi-check-lg"></i> TikTok Done
                                                        @else
                                                            TikTok
                                                        @endif
                                                    </span>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Quick Mark All / Reset Button -->
                                        <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'all']) }}" class="d-inline ms-1">
                                            @csrf
                                            @method('PATCH')
                                            @if($post->allPlatformsDone())
                                                <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2 rounded-pill" title="All platforms completed! Click to reset.">
                                                    <i class="bi bi-check-all"></i> <span style="font-size: 0.72rem;">All Done</span>
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-outline-primary py-1 px-2 rounded-pill" title="Mark all platforms as posted at once">
                                                    <span style="font-size: 0.72rem;">Mark All Done</span>
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                </td>

                                <!-- Workflow Status -->
                                <td>
                                    @if($post->status === 'published' || $post->allPlatformsDone())
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                            <i class="bi bi-check-circle-fill me-1"></i> Published
                                        </span>
                                    @elseif($post->status === 'scheduled')
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                            <i class="bi bi-clock me-1"></i> Scheduled
                                        </span>
                                    @elseif($post->status === 'ready')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                            <i class="bi bi-lightning-charge me-1"></i> Ready
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('business.social-posts.show', $post->id) }}" class="btn btn-light" title="View Preview & Copy">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('business.social-posts.edit', $post->id) }}" class="btn btn-light" title="Edit Post">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('business.social-posts.destroy', $post->id) }}" class="d-inline" onsubmit="return confirm('Delete this social post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light text-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($posts->hasPages())
                <div class="p-3 border-top">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
