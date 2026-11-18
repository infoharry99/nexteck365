@extends('layouts.business')

@section('title', $blog->title)

@section('content')
<!-- Header Navigation -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('business.blogs.index') }}" class="btn btn-light btn-sm border">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <span class="badge bg-dark rounded-pill mb-1">
                <i class="bi bi-calendar-event me-1"></i> Published: {{ $blog->published_date->format('F d, Y') }}
            </span>
            <h4 class="fw-bold mb-0 text-dark">{{ $blog->title }}</h4>
        </div>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('business.blogs.toggle_website', $blog->id) }}" method="POST">
            @csrf
            @method('PATCH')
            @if($blog->is_posted_on_website)
                <button type="submit" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Revert to Pending
                </button>
            @else
                <button type="submit" class="btn btn-success btn-sm shadow-sm text-white fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Mark as Uploaded to Website
                </button>
            @endif
        </form>
        <a href="{{ route('business.blogs.edit', $blog->id) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Main Article Column -->
    <div class="col-lg-8">
        <!-- Website Status Banner -->
        <div class="card mb-4 border-{{ $blog->is_posted_on_website ? 'success' : 'warning' }}">
            <div class="card-body p-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    @if($blog->is_posted_on_website)
                        <i class="bi bi-check-circle-fill text-success fs-3"></i>
                        <div>
                            <span class="fw-bold text-success d-block">Uploaded & Live on Website</span>
                            <small class="text-secondary">Marked as posted on {{ $blog->posted_on_website_at ? $blog->posted_on_website_at->format('M d, Y H:i') : 'Completed' }}</small>
                        </div>
                    @else
                        <i class="bi bi-clock-history text-warning fs-3"></i>
                        <div>
                            <span class="fw-bold text-dark d-block">Pending Website Upload</span>
                            <small class="text-secondary">Ready to copy or publish to your CMS. Click "Mark as Uploaded" once completed.</small>
                        </div>
                    @endif
                </div>
                <div>
                    <form action="{{ route('business.blogs.toggle_website', $blog->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $blog->is_posted_on_website ? 'btn-outline-secondary' : 'btn-success' }}">
                            {{ $blog->is_posted_on_website ? 'Unmark' : 'Mark as Done' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Article Card -->
        <div class="card p-4 p-md-5 mb-4 shadow-sm bg-white">
            @if($blog->image_url)
                <div class="mb-4">
                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="img-fluid rounded-4 w-100 shadow-sm" style="max-height: 420px; object-fit: cover;">
                </div>
            @endif

            <h1 class="fw-bold mb-3 text-dark display-6">{{ $blog->title }}</h1>

            <div class="d-flex align-items-center gap-3 text-secondary small mb-4 pb-3 border-bottom">
                <span><i class="bi bi-person me-1"></i> {{ $blog->author->name ?? 'Admin' }}</span>
                <span>&bull;</span>
                <span><i class="bi bi-calendar3 me-1"></i> {{ $blog->published_date->format('M d, Y') }}</span>
                <span>&bull;</span>
                <span><i class="bi bi-folder me-1"></i> {{ $blog->business->industry ?? 'Article' }}</span>
                @if($blog->ai_generated)
                    <span>&bull;</span>
                    <span class="badge bg-info-subtle text-info border"><i class="bi bi-robot me-1"></i>AI Generated</span>
                @endif
            </div>

            @if($blog->excerpt)
                <div class="lead text-secondary mb-4 p-3 bg-light rounded-3 border-start border-4 border-primary">
                    {{ $blog->excerpt }}
                </div>
            @endif

            <!-- Article Body Typography -->
            <div class="article-content text-dark lh-lg" style="font-size: 1.05rem;">
                {!! $blog->content !!}
            </div>
        </div>
    </div>

    <!-- Right Sidebar Metadata & Quick Actions -->
    <div class="col-lg-4">
        <!-- Post Information -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-info-circle me-2"></i>Post Details</h6>
            </div>
            <div class="list-group list-group-flush small">
                <div class="list-group-item d-flex justify-content-between">
                    <span class="text-secondary">Target Date:</span>
                    <strong>{{ $blog->published_date->format('Y-m-d') }}</strong>
                </div>
                <div class="list-group-item d-flex justify-content-between">
                    <span class="text-secondary">Status:</span>
                    <span class="badge bg-{{ $blog->status === 'published' ? 'success' : 'secondary' }} text-capitalize">{{ $blog->status }}</span>
                </div>
                <div class="list-group-item d-flex justify-content-between">
                    <span class="text-secondary">Website Status:</span>
                    <span class="badge bg-{{ $blog->is_posted_on_website ? 'success' : 'warning' }}">
                        {{ $blog->is_posted_on_website ? 'Posted to Website' : 'Pending Upload' }}
                    </span>
                </div>
                <div class="list-group-item d-flex justify-content-between">
                    <span class="text-secondary">Source:</span>
                    <span>{{ $blog->ai_generated ? 'OpenAI AI Writer' : 'Manual Author' }}</span>
                </div>
                <div class="list-group-item">
                    <span class="text-secondary d-block mb-1">Slug:</span>
                    <code class="text-dark">{{ $blog->slug }}</code>
                </div>
                @if($blog->seo_keywords)
                    <div class="list-group-item">
                        <span class="text-secondary d-block mb-1">SEO Keywords:</span>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach(explode(',', $blog->seo_keywords) as $kw)
                                <span class="badge bg-light text-dark border">{{ trim($kw) }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <div class="p-3 bg-light border-top">
                <button type="button" class="btn btn-outline-primary btn-sm w-100" onclick="copyHtmlToClipboard()">
                    <i class="bi bi-clipboard me-1"></i> Copy Article HTML to Clipboard
                </button>
                <div id="copyNotice" class="text-success small text-center mt-1 d-none">
                    <i class="bi bi-check-circle me-1"></i> HTML copied to clipboard!
                </div>
            </div>
        </div>

        <!-- Quick Help Card -->
        <div class="card bg-light border">
            <div class="card-body">
                <h6 class="fw-bold mb-2 small text-dark"><i class="bi bi-question-circle me-1 text-primary"></i>How to Publish to Your Website</h6>
                <ol class="small text-secondary mb-0 ps-3">
                    <li class="mb-1">Click <strong>"Copy Article HTML"</strong> above.</li>
                    <li class="mb-1">Paste into your WordPress, Webflow, Shopify, or custom CMS.</li>
                    <li class="mb-1">Download or link the featured cover image.</li>
                    <li>Click <strong>"Mark as Uploaded to Website"</strong> to keep your date-wise schedule synchronized.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script>
function copyHtmlToClipboard() {
    const content = `{!! addslashes($blog->content) !!}`;
    navigator.clipboard.writeText(content).then(() => {
        const notice = document.getElementById('copyNotice');
        notice.classList.remove('d-none');
        setTimeout(() => notice.classList.add('d-none'), 3000);
    });
}
</script>
@endsection
