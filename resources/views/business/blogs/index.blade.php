@extends('layouts.business')

@section('title', 'Blogs (Date-Wise)')

@section('content')
<!-- Header Row -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-journal-richtext text-primary me-2"></i>Date-Wise Blog Management</h4>
        <p class="text-secondary small mb-0">Create, schedule, generate with AI, and track blogs uploaded to your website date-wise.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('business.blogs.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="bi bi-pencil-square me-1"></i> Create Blog Post
        </a>
    </div>
</div>

<!-- Summary Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Total Articles</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalBlogs }}</h3>
                    <small class="text-muted">Calendar Content</small>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                    <i class="bi bi-journal-text fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Posted to Website</span>
                    <h3 class="fw-bold mb-0 text-success">{{ $postedToWebsite }}</h3>
                    <small class="text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> Uploaded & Live</small>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                    <i class="bi bi-globe2 fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Pending Website Upload</span>
                    <h3 class="fw-bold mb-0 text-warning">{{ $pendingUpload }}</h3>
                    <small class="text-muted"><i class="bi bi-clock-history"></i> Needs manual post</small>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                    <i class="bi bi-cloud-upload fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-4 border-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">AI Generated</span>
                    <h3 class="fw-bold mb-0 text-info">{{ $aiGeneratedCount }}</h3>
                    <small class="text-info fw-semibold"><i class="bi bi-magic"></i> OpenAI Assisted</small>
                </div>
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-3">
                    <i class="bi bi-robot fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Date-wise Filter & Quick Calendar Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('business.blogs.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary">Target Publication Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary">Website Upload Status</label>
                <select name="website_status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="posted" {{ request('website_status') === 'posted' ? 'selected' : '' }}>✅ Uploaded to Website (Done)</option>
                    <option value="pending" {{ request('website_status') === 'pending' ? 'selected' : '' }}>⏳ Pending Website Upload</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-secondary">Editorial Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-secondary">Keyword Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Title, keyword..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('business.blogs.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
            </div>
        </form>

        <!-- Active Date Quick Filter Pills -->
        @if($activeDates->isNotEmpty())
            <div class="d-flex flex-wrap align-items-center gap-1 mt-3 pt-3 border-top small">
                <span class="text-secondary fw-semibold me-2"><i class="bi bi-calendar3 me-1"></i>Date Navigation:</span>
                <a href="{{ route('business.blogs.index', ['date' => date('Y-m-d')]) }}" class="badge {{ request('date') === date('Y-m-d') ? 'bg-primary' : 'bg-light text-dark border' }} text-decoration-none py-1 px-2">
                    Today ({{ date('M d') }})
                </a>
                @foreach($activeDates as $ad)
                    <a href="{{ route('business.blogs.index', ['date' => $ad->published_date->format('Y-m-d')]) }}" class="badge {{ request('date') === $ad->published_date->format('Y-m-d') ? 'bg-primary' : 'bg-light text-dark border' }} text-decoration-none py-1 px-2">
                        {{ $ad->published_date->format('M d, Y') }} ({{ $ad->count }})
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Blogs Listing Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="80">Image</th>
                    <th>Date & Article Title</th>
                    <th>Author / Source</th>
                    <th>Editorial Status</th>
                    <th>Website Upload Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $blog)
                    <tr>
                        <td>
                            @if($blog->image_url)
                                <img src="{{ $blog->image_url }}" alt="Cover" class="rounded object-fit-cover shadow-sm" style="width: 60px; height: 45px;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-secondary border" style="width: 60px; height: 45px;">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-dark rounded-pill" style="font-size: 0.7rem;">
                                    <i class="bi bi-calendar-event me-1"></i>{{ $blog->published_date->format('M d, Y') }}
                                </span>
                                @if($blog->ai_generated)
                                    <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 0.65rem;">
                                        <i class="bi bi-magic me-1"></i>AI Generated
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('business.blogs.show', $blog->id) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $blog->title }}
                            </a>
                            <div class="text-secondary small text-truncate" style="max-width: 450px;">
                                {{ $blog->excerpt }}
                            </div>
                        </td>
                        <td>
                            <span class="small fw-semibold text-dark">{{ $blog->author->name ?? 'Admin' }}</span>
                            @if($blog->seo_keywords)
                                <div class="text-muted small" style="font-size: 0.72rem;">Keywords: {{ Str::limit($blog->seo_keywords, 25) }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $blog->status === 'published' ? 'success' : ($blog->status === 'scheduled' ? 'info' : 'secondary') }} text-capitalize">
                                {{ $blog->status }}
                            </span>
                        </td>
                        <td>
                            @if($blog->is_posted_on_website)
                                <div>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        <i class="bi bi-check-circle-fill me-1"></i> Uploaded (Done)
                                    </span>
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                    {{ $blog->posted_on_website_at ? $blog->posted_on_website_at->format('M d, H:i') : 'Completed' }}
                                </small>
                            @else
                                <div>
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                        <i class="bi bi-clock me-1"></i> Pending Upload
                                    </span>
                                </div>
                                <form action="{{ route('business.blogs.toggle_website', $blog->id) }}" method="POST" class="d-inline mt-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-success btn-sm py-0 px-2 mt-1" style="font-size: 0.75rem;" title="Click to mark uploaded to your website">
                                        <i class="bi bi-check2"></i> Mark as Done
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('business.blogs.show', $blog->id) }}" class="btn btn-sm btn-outline-primary" title="Preview Article">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('business.blogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit Article">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('business.blogs.toggle_website', $blog->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $blog->is_posted_on_website ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $blog->is_posted_on_website ? 'Revert to Pending' : 'Mark as Posted to Website' }}">
                                        <i class="bi {{ $blog->is_posted_on_website ? 'bi-arrow-counterclockwise' : 'bi-cloud-check' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('business.blogs.destroy', $blog->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this blog post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            No blog articles found for the selected filter.
                            <div class="mt-2">
                                <a href="{{ route('business.blogs.create') }}" class="btn btn-sm btn-primary">Create Your First Blog</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($blogs->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $blogs->links() }}
        </div>
    @endif
</div>
@endsection
