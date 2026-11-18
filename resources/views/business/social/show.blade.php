@extends('layouts.business')

@section('title', 'Social Post: ' . $post->title)

@section('content')
<!-- Header & Back Navigation -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                <i class="bi bi-calendar-event me-1"></i> {{ $post->scheduled_date->format('M d, Y') }} ({{ $post->scheduled_date->format('l') }})
            </span>
            @if($post->ai_generated)
                <span class="badge bg-purple-subtle text-purple border" style="background-color: #f3e8ff; color: #7e22ce;">
                    <i class="bi bi-stars"></i> AI Generated
                </span>
            @endif
            @if($post->allPlatformsDone())
                <span class="badge bg-success-subtle text-success border border-success-subtle">
                    <i class="bi bi-check-all"></i> All Platforms Done
                </span>
            @endif
        </div>
        <h4 class="fw-bold mb-0 text-dark">{{ $post->title }}</h4>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('business.social-posts.edit', $post->id) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Post
        </a>
        <a href="{{ route('business.social-posts.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Calendar
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Copy, Media, and Quick Copy Utilities -->
    <div class="col-lg-7">
        <!-- Caption & Copy Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-chat-left-text me-2"></i>Post Caption & Copy</h6>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary btn-sm" onclick="copyFullPost()">
                        <i class="bi bi-clipboard me-1"></i> Copy Caption & #Tags
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="p-3 bg-light rounded-3 mb-3" style="white-space: pre-wrap; font-size: 0.92rem; line-height: 1.6;" id="postCaptionText">{{ $post->caption }}</div>

                @if($post->hashtags)
                    <div class="border-top pt-3">
                        <span class="text-secondary small fw-semibold d-block mb-1">Hashtags:</span>
                        <div class="p-2 bg-light rounded border text-primary small" id="postHashtagsText">
                            {{ $post->hashtags }}
                        </div>
                    </div>
                @endif
            </div>
            <div class="card-footer bg-white py-2 d-flex justify-content-between align-items-center">
                <small class="text-muted"><i class="bi bi-person me-1"></i> Created by {{ $post->user->name ?? 'System' }}</small>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light btn-sm text-secondary" onclick="copyCaptionOnly()">Copy Caption Only</button>
                    @if($post->hashtags)
                        <button type="button" class="btn btn-light btn-sm text-secondary" onclick="copyHashtagsOnly()">Copy #Tags Only</button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Media Asset Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-image me-2"></i>Post Media Asset</h6>
            </div>
            <div class="card-body">
                @if($post->media_url)
                    @php $fullMediaUrl = Str::startsWith($post->media_url, 'http') ? $post->media_url : asset('storage/' . $post->media_url); @endphp
                    <div class="text-center bg-dark p-2 rounded-3 mb-3">
                        <img src="{{ $fullMediaUrl }}" alt="Artwork" class="img-fluid rounded-2" style="max-height: 380px;">
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><i class="bi bi-check-circle-fill text-success me-1"></i> Ready for Instagram, Facebook, LinkedIn, TikTok</span>
                        <a href="{{ $fullMediaUrl }}" target="_blank" download class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-download me-1"></i> Open / Download Asset
                        </a>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-image fs-1 d-block mb-2 text-secondary"></i>
                        <p class="small mb-0">No media uploaded. This is a text-only post.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Platform Publication Tracker & Simulated Mockups -->
    <div class="col-lg-5">
        <!-- Platform Specific Completion Tracker -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check2-square text-success me-2"></i>Platform Posting Tracker</h6>
                <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'all']) }}">
                    @csrf
                    @method('PATCH')
                    @if($post->allPlatformsDone())
                        <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Reset all to pending">
                            Reset All
                        </button>
                    @else
                        <button type="submit" class="btn btn-sm btn-outline-success py-0 px-2" title="Mark all platforms as done">
                            <i class="bi bi-check-all"></i> Mark All Done
                        </button>
                    @endif
                </form>
            </div>
            <div class="list-group list-group-flush">
                <!-- Instagram Item -->
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 rounded-circle" style="background-color: rgba(225, 48, 108, 0.1); color: #E1306C;">
                            <i class="bi bi-instagram fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">Instagram</div>
                            @if($post->is_instagram_posted)
                                <small class="text-success"><i class="bi bi-check-circle-fill"></i> Posted {{ $post->instagram_posted_at?->format('M d, H:i') ?? '' }}</small>
                            @else
                                <small class="text-muted"><i class="bi bi-clock"></i> Pending upload</small>
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'instagram']) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm rounded-pill px-3 {{ $post->is_instagram_posted ? 'btn-success text-white' : 'btn-outline-secondary' }}">
                            @if($post->is_instagram_posted)
                                <i class="bi bi-check-lg"></i> Done
                            @else
                                Mark Done
                            @endif
                        </button>
                    </form>
                </div>

                <!-- Facebook Item -->
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 rounded-circle" style="background-color: rgba(24, 119, 242, 0.1); color: #1877F2;">
                            <i class="bi bi-facebook fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">Facebook</div>
                            @if($post->is_facebook_posted)
                                <small class="text-success"><i class="bi bi-check-circle-fill"></i> Posted {{ $post->facebook_posted_at?->format('M d, H:i') ?? '' }}</small>
                            @else
                                <small class="text-muted"><i class="bi bi-clock"></i> Pending upload</small>
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'facebook']) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm rounded-pill px-3 {{ $post->is_facebook_posted ? 'btn-success text-white' : 'btn-outline-secondary' }}">
                            @if($post->is_facebook_posted)
                                <i class="bi bi-check-lg"></i> Done
                            @else
                                Mark Done
                            @endif
                        </button>
                    </form>
                </div>

                <!-- LinkedIn Item -->
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 rounded-circle" style="background-color: rgba(10, 102, 194, 0.1); color: #0A66C2;">
                            <i class="bi bi-linkedin fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">LinkedIn</div>
                            @if($post->is_linkedin_posted)
                                <small class="text-success"><i class="bi bi-check-circle-fill"></i> Posted {{ $post->linkedin_posted_at?->format('M d, H:i') ?? '' }}</small>
                            @else
                                <small class="text-muted"><i class="bi bi-clock"></i> Pending upload</small>
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'linkedin']) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm rounded-pill px-3 {{ $post->is_linkedin_posted ? 'btn-success text-white' : 'btn-outline-secondary' }}">
                            @if($post->is_linkedin_posted)
                                <i class="bi bi-check-lg"></i> Done
                            @else
                                Mark Done
                            @endif
                        </button>
                    </form>
                </div>

                <!-- TikTok Item -->
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 rounded-circle bg-dark text-white">
                            <i class="bi bi-tiktok fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">TikTok</div>
                            @if($post->is_tiktok_posted)
                                <small class="text-success"><i class="bi bi-check-circle-fill"></i> Posted {{ $post->tiktok_posted_at?->format('M d, H:i') ?? '' }}</small>
                            @else
                                <small class="text-muted"><i class="bi bi-clock"></i> Pending upload</small>
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('business.social-posts.toggle_platform', [$post->id, 'tiktok']) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm rounded-pill px-3 {{ $post->is_tiktok_posted ? 'btn-success text-white' : 'btn-outline-secondary' }}">
                            @if($post->is_tiktok_posted)
                                <i class="bi bi-check-lg"></i> Done
                            @else
                                Mark Done
                            @endif
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabbed Platform Mockups -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white py-2 d-flex justify-content-between align-items-center">
                <span class="small fw-bold"><i class="bi bi-eye me-1"></i> Social Mockup</span>
                <ul class="nav nav-pills gap-1" id="showMockupTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active py-0 px-2 btn-sm text-white" data-bs-toggle="pill" data-bs-target="#show-mockup-insta" type="button" style="font-size: 0.75rem;">
                            <i class="bi bi-instagram"></i>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-0 px-2 btn-sm text-white" data-bs-toggle="pill" data-bs-target="#show-mockup-li" type="button" style="font-size: 0.75rem;">
                            <i class="bi bi-linkedin"></i>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-0 px-2 btn-sm text-white" data-bs-toggle="pill" data-bs-target="#show-mockup-fb" type="button" style="font-size: 0.75rem;">
                            <i class="bi bi-facebook"></i>
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-3 bg-light">
                <div class="tab-content">
                    <!-- Instagram Mockup -->
                    <div class="tab-pane fade show active" id="show-mockup-insta">
                        <div class="card border shadow-sm mx-auto bg-white" style="max-width: 360px; border-radius: 12px; overflow: hidden;">
                            <div class="d-flex align-items-center p-2 border-bottom">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-2" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                    {{ substr(Auth::user()->business->name ?? 'B', 0, 1) }}
                                </div>
                                <div class="overflow-hidden flex-grow-1">
                                    <div class="fw-bold text-dark small text-truncate">{{ Str::slug(Auth::user()->business->name ?? 'mybusiness') }}</div>
                                </div>
                            </div>
                            @if($post->media_url)
                                <img src="{{ Str::startsWith($post->media_url, 'http') ? $post->media_url : asset('storage/' . $post->media_url) }}" alt="Preview" class="w-100 object-fit-cover" style="max-height: 260px;">
                            @endif
                            <div class="p-2">
                                <div class="small text-dark" style="font-size: 0.8rem;">
                                    <span class="fw-bold me-1">{{ Str::slug(Auth::user()->business->name ?? 'mybusiness') }}</span>
                                    {{ Str::limit($post->caption, 180) }}
                                </div>
                                @if($post->hashtags)
                                    <div class="text-primary mt-1" style="font-size: 0.72rem;">{{ $post->hashtags }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- LinkedIn Mockup -->
                    <div class="tab-pane fade" id="show-mockup-li">
                        <div class="card border shadow-sm mx-auto bg-white p-3" style="max-width: 360px;">
                            <h6 class="mb-0 fw-bold small text-dark">{{ Auth::user()->business->name ?? 'Business Name' }}</h6>
                            <p class="small text-dark mb-2" style="font-size: 0.8rem; white-space: pre-line;">{{ Str::limit($post->caption, 220) }}</p>
                            @if($post->media_url)
                                <img src="{{ Str::startsWith($post->media_url, 'http') ? $post->media_url : asset('storage/' . $post->media_url) }}" alt="Preview" class="w-100 rounded-1 object-fit-cover mb-2" style="max-height: 180px;">
                            @endif
                        </div>
                    </div>

                    <!-- Facebook Mockup -->
                    <div class="tab-pane fade" id="show-mockup-fb">
                        <div class="card border shadow-sm mx-auto bg-white p-3" style="max-width: 360px;">
                            <h6 class="mb-0 fw-bold small text-dark">{{ Auth::user()->business->name ?? 'Business Name' }}</h6>
                            <p class="small text-dark mb-2" style="font-size: 0.8rem; white-space: pre-line;">{{ Str::limit($post->caption, 220) }}</p>
                            @if($post->media_url)
                                <img src="{{ Str::startsWith($post->media_url, 'http') ? $post->media_url : asset('storage/' . $post->media_url) }}" alt="Preview" class="w-100 rounded-1 object-fit-cover mb-2" style="max-height: 180px;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyFullPost() {
    const caption = document.getElementById('postCaptionText').innerText;
    const hashtags = document.getElementById('postHashtagsText') ? document.getElementById('postHashtagsText').innerText : '';
    const fullText = caption + (hashtags ? "\n\n" + hashtags : "");
    navigator.clipboard.writeText(fullText).then(() => {
        alert('Caption and hashtags copied to clipboard!');
    });
}

function copyCaptionOnly() {
    const caption = document.getElementById('postCaptionText').innerText;
    navigator.clipboard.writeText(caption).then(() => {
        alert('Caption copied to clipboard!');
    });
}

function copyHashtagsOnly() {
    const hashtags = document.getElementById('postHashtagsText') ? document.getElementById('postHashtagsText').innerText : '';
    if (hashtags) {
        navigator.clipboard.writeText(hashtags).then(() => {
            alert('Hashtags copied to clipboard!');
        });
    }
}
</script>
@endsection
