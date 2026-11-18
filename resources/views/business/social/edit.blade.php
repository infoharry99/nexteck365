@extends('layouts.business')

@section('title', 'Edit Social Media Post')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-11">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-pencil text-primary me-2"></i>Edit Social Media Post</h4>
                <p class="text-secondary small mb-0">Update copy, media, target platforms, and individual network publication states.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('business.social-posts.show', $post->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-eye me-1"></i> View Post Card
                </a>
                <a href="{{ route('business.social-posts.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Calendar
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Edit Form -->
            <div class="col-lg-7">
                <form action="{{ route('business.social-posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="media_url" id="mediaUrlField" value="{{ $post->media_url }}">

                    <!-- Section 1: Scheduling & Platforms -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-calendar-event me-2"></i>1. Date & Target Platforms</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Scheduled Date <span class="text-danger">*</span></label>
                                    <input type="date" name="scheduled_date" class="form-control" value="{{ old('scheduled_date', $post->scheduled_date->format('Y-m-d')) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Media Type</label>
                                    <select name="media_type" class="form-select">
                                        <option value="image" {{ old('media_type', $post->media_type) == 'image' ? 'selected' : '' }}>Single Image / Photo</option>
                                        <option value="video" {{ old('media_type', $post->media_type) == 'video' ? 'selected' : '' }}>Short Video / Reel</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold d-block">Target Platforms <span class="text-danger">*</span></label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="platforms[]" value="instagram" id="platformInsta" {{ $post->isPlatformSelected('instagram') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="platformInsta">
                                                <i class="bi bi-instagram" style="color: #E1306C;"></i> Instagram
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="platforms[]" value="facebook" id="platformFb" {{ $post->isPlatformSelected('facebook') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="platformFb">
                                                <i class="bi bi-facebook" style="color: #1877F2;"></i> Facebook
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="platforms[]" value="linkedin" id="platformLi" {{ $post->isPlatformSelected('linkedin') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="platformLi">
                                                <i class="bi bi-linkedin" style="color: #0A66C2;"></i> LinkedIn
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="platforms[]" value="tiktok" id="platformTt" {{ $post->isPlatformSelected('tiktok') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="platformTt">
                                                <i class="bi bi-tiktok text-dark"></i> TikTok
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Copy, Hook & Hashtags -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-chat-square-quote me-2"></i>2. Hook, Caption & Hashtags</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Post Title / Hook <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="titleInput" class="form-control" value="{{ old('title', $post->title) }}" required oninput="updateLivePreview()">
                                </div>

                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-semibold mb-0">Post Caption <span class="text-danger">*</span></label>
                                        <span class="badge bg-light text-secondary border" id="captionCharCount">0 characters</span>
                                    </div>
                                    <textarea name="caption" id="captionInput" class="form-control" rows="8" required oninput="updateLivePreview()">{{ old('caption', $post->caption) }}</textarea>

                                    <!-- Quick Emoji Bar -->
                                    <div class="d-flex flex-wrap gap-1 mt-2">
                                        <span class="text-secondary small me-1">Quick Emojis:</span>
                                        @foreach(['🚀', '🔥', '💡', '✨', '📊', '📈', '👇', '🎯', '✅', '⚡', '💼', '🔗'] as $emoji)
                                            <button type="button" class="btn btn-sm btn-light border py-0 px-2" onclick="insertEmoji('{{ $emoji }}')">{{ $emoji }}</button>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Hashtags</label>
                                    <input type="text" name="hashtags" id="hashtagsInput" class="form-control" value="{{ old('hashtags', $post->hashtags) }}" oninput="updateLivePreview()">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Media Upload -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-image me-2"></i>3. Media / Artwork</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label small fw-semibold">Replace File</label>
                                    <input type="file" name="media_file" id="mediaFileInput" class="form-control" accept="image/*,video/*" onchange="previewUploadedFile(event)">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold">Or Image URL</label>
                                    <input type="url" id="manualImageUrlInput" class="form-control" value="{{ Str::startsWith($post->media_url, 'http') ? $post->media_url : '' }}" placeholder="https://..." oninput="handleManualImageUrl(this.value)">
                                </div>

                                <div class="col-12" id="imagePreviewContainer" style="{{ $post->media_url ? '' : 'display: none;' }}">
                                    <div class="p-2 border rounded-3 bg-light d-flex align-items-center gap-3">
                                        <img id="imagePreviewEl" src="{{ Str::startsWith($post->media_url, 'http') ? $post->media_url : asset('storage/' . $post->media_url) }}" alt="Preview" class="rounded-2 object-fit-cover shadow-sm" style="width: 100px; height: 100px;">
                                        <div>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle mb-1"><i class="bi bi-check-circle"></i> Current Artwork</span>
                                            <p class="small text-secondary mb-1">Live media attached to this post.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Platform Posting Status (Mark Done) -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-check2-circle me-2"></i>4. Platform Publication Status (Mark Done)</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-sm-6 col-md-3">
                                    <div class="form-check form-switch p-2 border rounded-3 bg-light">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_instagram_posted" value="1" id="instaPostedCheck" {{ $post->is_instagram_posted ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold small" for="instaPostedCheck">
                                            <i class="bi bi-instagram" style="color: #E1306C;"></i> Instagram Done
                                        </label>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3">
                                    <div class="form-check form-switch p-2 border rounded-3 bg-light">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_facebook_posted" value="1" id="fbPostedCheck" {{ $post->is_facebook_posted ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold small" for="fbPostedCheck">
                                            <i class="bi bi-facebook" style="color: #1877F2;"></i> Facebook Done
                                        </label>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3">
                                    <div class="form-check form-switch p-2 border rounded-3 bg-light">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_linkedin_posted" value="1" id="liPostedCheck" {{ $post->is_linkedin_posted ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold small" for="liPostedCheck">
                                            <i class="bi bi-linkedin" style="color: #0A66C2;"></i> LinkedIn Done
                                        </label>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3">
                                    <div class="form-check form-switch p-2 border rounded-3 bg-light">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_tiktok_posted" value="1" id="ttPostedCheck" {{ $post->is_tiktok_posted ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold small" for="ttPostedCheck">
                                            <i class="bi bi-tiktok text-dark"></i> TikTok Done
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6 mt-3">
                                    <label class="form-label small fw-semibold">Overall Workflow Status</label>
                                    <select name="status" class="form-select">
                                        <option value="scheduled" {{ $post->status == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="ready" {{ $post->status == 'ready' ? 'selected' : '' }}>Ready to Post</option>
                                        <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>Published (All Done)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-flex justify-content-end gap-2 mb-5">
                        <a href="{{ route('business.social-posts.show', $post->id) }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i> Update Post
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Interactive Mockup -->
            <div class="col-lg-5">
                <div class="sticky-top" style="top: 20px;">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-dark text-white py-2 d-flex justify-content-between align-items-center">
                            <span class="small fw-bold"><i class="bi bi-phone me-1"></i> Post Live Preview</span>
                            <ul class="nav nav-pills gap-1" id="mockupTabs" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link active py-0 px-2 btn-sm text-white" data-bs-toggle="pill" data-bs-target="#mockup-insta" type="button" style="font-size: 0.75rem;">
                                        <i class="bi bi-instagram"></i>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link py-0 px-2 btn-sm text-white" data-bs-toggle="pill" data-bs-target="#mockup-li" type="button" style="font-size: 0.75rem;">
                                        <i class="bi bi-linkedin"></i>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link py-0 px-2 btn-sm text-white" data-bs-toggle="pill" data-bs-target="#mockup-fb" type="button" style="font-size: 0.75rem;">
                                        <i class="bi bi-facebook"></i>
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body p-3 bg-light">
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="mockup-insta">
                                    <div class="card border shadow-sm mx-auto bg-white" style="max-width: 380px; border-radius: 12px; overflow: hidden;">
                                        <div class="d-flex align-items-center p-2 border-bottom">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-2" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                                {{ substr(Auth::user()->business->name ?? 'B', 0, 1) }}
                                            </div>
                                            <div class="overflow-hidden flex-grow-1">
                                                <div class="fw-bold text-dark small text-truncate">{{ Str::slug(Auth::user()->business->name ?? 'mybusiness') }}</div>
                                            </div>
                                        </div>
                                        <div style="background-color: #111; min-height: 200px;" class="d-flex align-items-center justify-content-center">
                                            <img id="mockupImageInsta" src="{{ $post->media_url ? (Str::startsWith($post->media_url, 'http') ? $post->media_url : asset('storage/' . $post->media_url)) : 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80' }}" alt="Preview" class="w-100 object-fit-cover" style="max-height: 280px;">
                                        </div>
                                        <div class="p-2">
                                            <div class="small text-dark" style="font-size: 0.8rem;">
                                                <span class="fw-bold me-1">{{ Str::slug(Auth::user()->business->name ?? 'mybusiness') }}</span>
                                                <span id="mockupCaptionInsta">{{ $post->caption }}</span>
                                            </div>
                                            <div class="text-primary mt-1" style="font-size: 0.72rem;" id="mockupHashtagsInsta">{{ $post->hashtags }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="mockup-li">
                                    <div class="card border shadow-sm mx-auto bg-white p-3" style="max-width: 380px;">
                                        <h6 class="mb-0 fw-bold small text-dark">{{ Auth::user()->business->name ?? 'Business Name' }}</h6>
                                        <p class="small text-dark mb-2" id="mockupCaptionLi" style="font-size: 0.8rem; white-space: pre-line;">{{ $post->caption }}</p>
                                        <img id="mockupImageLi" src="{{ $post->media_url ? (Str::startsWith($post->media_url, 'http') ? $post->media_url : asset('storage/' . $post->media_url)) : 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80' }}" alt="Preview" class="w-100 rounded-1 object-fit-cover mb-2" style="max-height: 200px;">
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="mockup-fb">
                                    <div class="card border shadow-sm mx-auto bg-white p-3" style="max-width: 380px;">
                                        <h6 class="mb-0 fw-bold small text-dark">{{ Auth::user()->business->name ?? 'Business Name' }}</h6>
                                        <p class="small text-dark mb-2" id="mockupCaptionFb" style="font-size: 0.8rem; white-space: pre-line;">{{ $post->caption }}</p>
                                        <img id="mockupImageFb" src="{{ $post->media_url ? (Str::startsWith($post->media_url, 'http') ? $post->media_url : asset('storage/' . $post->media_url)) : 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80' }}" alt="Preview" class="w-100 rounded-1 object-fit-cover mb-2" style="max-height: 200px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function insertEmoji(emoji) {
    const textarea = document.getElementById('captionInput');
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = textarea.value;
    textarea.value = text.substring(0, start) + emoji + text.substring(end);
    textarea.selectionStart = textarea.selectionEnd = start + emoji.length;
    textarea.focus();
    updateLivePreview();
}

function updateLivePreview() {
    const caption = document.getElementById('captionInput').value;
    const hashtags = document.getElementById('hashtagsInput').value;
    document.getElementById('captionCharCount').textContent = `${caption.length} characters`;

    document.getElementById('mockupCaptionInsta').textContent = caption.substring(0, 150) + (caption.length > 150 ? '... more' : '');
    document.getElementById('mockupCaptionLi').textContent = caption;
    document.getElementById('mockupCaptionFb').textContent = caption;
    document.getElementById('mockupHashtagsInsta').textContent = hashtags;
}

function handleManualImageUrl(url) {
    if (url && url.startsWith('http')) {
        document.getElementById('mediaUrlField').value = url;
        document.getElementById('imagePreviewEl').src = url;
        document.getElementById('imagePreviewContainer').style.display = 'block';
        document.getElementById('mockupImageInsta').src = url;
        document.getElementById('mockupImageLi').src = url;
        document.getElementById('mockupImageFb').src = url;
    }
}

function previewUploadedFile(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const dataUrl = e.target.result;
            document.getElementById('imagePreviewEl').src = dataUrl;
            document.getElementById('imagePreviewContainer').style.display = 'block';
            document.getElementById('mockupImageInsta').src = dataUrl;
            document.getElementById('mockupImageLi').src = dataUrl;
            document.getElementById('mockupImageFb').src = dataUrl;
        };
        reader.readAsDataURL(file);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateLivePreview();
});
</script>
@endsection
