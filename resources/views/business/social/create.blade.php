@extends('layouts.business')

@section('title', 'Create Social Media Post')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-11">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-pencil-square text-primary me-2"></i>Create Daily Social Media Post</h4>
                <p class="text-secondary small mb-0">Craft manually or generate multi-platform posts for Instagram, Facebook, LinkedIn, and TikTok using OpenAI.</p>
            </div>
            <a href="{{ route('business.social-posts.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Calendar
            </a>
        </div>

        <!-- Mode Selector / AI Generator Banner -->
        <div class="card mb-4 border-primary shadow-sm bg-primary bg-opacity-10">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-primary px-3 py-1">AI ASSISTANT</span>
                            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-magic text-warning me-1"></i> Instant AI Social Post Generator</h5>
                        </div>
                        <p class="text-secondary small mb-0">
                            Enter a focus topic or goal, select your tone, and let OpenAI generate a magnetic hook, viral caption with emojis, trending hashtags, and creative artwork directly into the form.
                        </p>
                    </div>
                </div>

                <div class="row g-2 mt-3 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-lightbulb text-warning"></i></span>
                            <input type="text" id="aiTopicInput" class="form-control" placeholder="e.g. 3 Tips for High-Growth B2B Leaders, or Product Spotlight">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="aiToneInput" class="form-select">
                            <option value="engaging" selected>Tone: Engaging & Punchy</option>
                            <option value="professional">Tone: Professional & Authoritative</option>
                            <option value="thought_leadership">Tone: Thought Leadership</option>
                            <option value="casual">Tone: Casual & Relatable</option>
                            <option value="promotional">Tone: Promotional & Offer-Led</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="button" id="aiGenerateBtn" class="btn btn-primary fw-semibold flex-grow-1" onclick="triggerAiSocialGeneration()">
                            <i class="bi bi-robot me-1"></i> Generate with AI & Fill Form
                        </button>
                    </div>
                </div>
                <div id="aiLoadingIndicator" class="small text-primary mt-2 d-none">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                    OpenAI is crafting your post hook, viral caption, emojis, hashtags, and visual art...
                </div>
            </div>
        </div>

        <!-- Form and Live Preview Layout -->
        <div class="row g-4">
            <!-- Left Column: Post Form -->
            <div class="col-lg-7">
                <form action="{{ route('business.social-posts.store') }}" method="POST" enctype="multipart/form-data" id="socialPostForm">
                    @csrf
                    <input type="hidden" name="ai_generated" id="aiGeneratedField" value="0">
                    <input type="hidden" name="media_url" id="mediaUrlField" value="">

                    <!-- Section 1: Scheduling & Target Platforms -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-calendar-event me-2"></i>1. Date & Target Platforms</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Scheduled Date <span class="text-danger">*</span></label>
                                    <input type="date" name="scheduled_date" id="scheduledDateField" class="form-control" value="{{ old('scheduled_date', $defaultDate) }}" required>
                                    <small class="text-muted">Post will appear on this calendar date.</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Media Type</label>
                                    <select name="media_type" id="mediaTypeSelect" class="form-select">
                                        <option value="image" selected>Single Image / Carousel Photo</option>
                                        <option value="video">Short Video / Reel / Clip</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold d-block">Target Platforms <span class="text-danger">*</span></label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input platform-checkbox" type="checkbox" name="platforms[]" value="instagram" id="platformInsta" checked>
                                            <label class="form-check-label fw-semibold" for="platformInsta">
                                                <i class="bi bi-instagram" style="color: #E1306C;"></i> Instagram
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input platform-checkbox" type="checkbox" name="platforms[]" value="facebook" id="platformFb" checked>
                                            <label class="form-check-label fw-semibold" for="platformFb">
                                                <i class="bi bi-facebook" style="color: #1877F2;"></i> Facebook
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input platform-checkbox" type="checkbox" name="platforms[]" value="linkedin" id="platformLi" checked>
                                            <label class="form-check-label fw-semibold" for="platformLi">
                                                <i class="bi bi-linkedin" style="color: #0A66C2;"></i> LinkedIn
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input platform-checkbox" type="checkbox" name="platforms[]" value="tiktok" id="platformTt" checked>
                                            <label class="form-check-label fw-semibold" for="platformTt">
                                                <i class="bi bi-tiktok text-dark"></i> TikTok
                                            </label>
                                        </div>
                                    </div>
                                    <small class="text-muted">Select all social networks where you intend to publish this daily post.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Post Content & Creative -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-chat-square-quote me-2"></i>2. Hook, Caption & Hashtags</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Post Title / Hook <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="titleInput" class="form-control" placeholder="e.g. 3 Costly Bottlenecks Hurting Modern Teams in 2026" value="{{ old('title') }}" required oninput="updateLivePreview()">
                                    <small class="text-muted">Catchy first line or campaign theme for your team.</small>
                                </div>

                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-semibold mb-0">Post Caption <span class="text-danger">*</span></label>
                                        <span class="badge bg-light text-secondary border" id="captionCharCount">0 characters</span>
                                    </div>
                                    <textarea name="caption" id="captionInput" class="form-control" rows="8" placeholder="Write your full social caption here with emojis, value points, and a clear call-to-action..." required oninput="updateLivePreview()">{{ old('caption') }}</textarea>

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
                                    <input type="text" name="hashtags" id="hashtagsInput" class="form-control" placeholder="#BusinessGrowth #TechLeadership #Innovation #Productivity" value="{{ old('hashtags') }}" oninput="updateLivePreview()">
                                    <small class="text-muted">Space or comma-separated hashtags.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Media & Artwork Upload -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-image me-2"></i>3. Media / Artwork</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label small fw-semibold">Upload Image / Video File</label>
                                    <input type="file" name="media_file" id="mediaFileInput" class="form-control" accept="image/*,video/*" onchange="previewUploadedFile(event)">
                                    <small class="text-muted">Supported formats: JPG, PNG, WEBP, MP4 (Max 20MB)</small>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold">Or Image URL</label>
                                    <input type="url" id="manualImageUrlInput" class="form-control" placeholder="https://images.unsplash.com/..." oninput="handleManualImageUrl(this.value)">
                                </div>

                                <div class="col-12" id="imagePreviewContainer" style="display: none;">
                                    <div class="p-2 border rounded-3 bg-light d-flex align-items-center gap-3">
                                        <img id="imagePreviewEl" src="" alt="Post Artwork Preview" class="rounded-2 object-fit-cover shadow-sm" style="width: 100px; height: 100px;">
                                        <div>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle mb-1"><i class="bi bi-check-circle"></i> Media Loaded</span>
                                            <p class="small text-secondary mb-1" id="mediaPreviewCaption">Artwork ready for publication.</p>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="clearSelectedMedia()"><i class="bi bi-trash"></i> Remove</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Initial Platform Status & Workflow -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-check2-circle me-2"></i>4. Initial Platform Posting Status</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-secondary small mb-3">If you have already posted this content to any network manually, check it below to mark it done immediately upon saving.</p>

                            <div class="row g-3">
                                <div class="col-sm-6 col-md-3">
                                    <div class="form-check form-switch p-2 border rounded-3 bg-light">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_instagram_posted" value="1" id="instaPostedCheck">
                                        <label class="form-check-label fw-semibold small" for="instaPostedCheck">
                                            <i class="bi bi-instagram" style="color: #E1306C;"></i> Instagram Done
                                        </label>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3">
                                    <div class="form-check form-switch p-2 border rounded-3 bg-light">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_facebook_posted" value="1" id="fbPostedCheck">
                                        <label class="form-check-label fw-semibold small" for="fbPostedCheck">
                                            <i class="bi bi-facebook" style="color: #1877F2;"></i> Facebook Done
                                        </label>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3">
                                    <div class="form-check form-switch p-2 border rounded-3 bg-light">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_linkedin_posted" value="1" id="liPostedCheck">
                                        <label class="form-check-label fw-semibold small" for="liPostedCheck">
                                            <i class="bi bi-linkedin" style="color: #0A66C2;"></i> LinkedIn Done
                                        </label>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3">
                                    <div class="form-check form-switch p-2 border rounded-3 bg-light">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_tiktok_posted" value="1" id="ttPostedCheck">
                                        <label class="form-check-label fw-semibold small" for="ttPostedCheck">
                                            <i class="bi bi-tiktok text-dark"></i> TikTok Done
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6 mt-3">
                                    <label class="form-label small fw-semibold">Workflow Status</label>
                                    <select name="status" class="form-select">
                                        <option value="scheduled" selected>Scheduled</option>
                                        <option value="ready">Ready to Post</option>
                                        <option value="draft">Draft</option>
                                        <option value="published">Published (All Done)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-flex justify-content-end gap-2 mb-5">
                        <a href="{{ route('business.social-posts.index') }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i> Save Social Media Post
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Interactive Live Social Mockup -->
            <div class="col-lg-5">
                <div class="sticky-top" style="top: 20px;">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-dark text-white py-2 d-flex justify-content-between align-items-center">
                            <span class="small fw-bold"><i class="bi bi-phone me-1"></i> Live Social Media Preview</span>
                            <!-- Platform Preview Switcher Tabs -->
                            <ul class="nav nav-pills nav-fill gap-1" id="mockupTabs" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link active py-0 px-2 btn-sm text-white" id="p-insta-tab" data-bs-toggle="pill" data-bs-target="#mockup-insta" type="button" style="font-size: 0.75rem;">
                                        <i class="bi bi-instagram"></i>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link py-0 px-2 btn-sm text-white" id="p-li-tab" data-bs-toggle="pill" data-bs-target="#mockup-li" type="button" style="font-size: 0.75rem;">
                                        <i class="bi bi-linkedin"></i>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link py-0 px-2 btn-sm text-white" id="p-fb-tab" data-bs-toggle="pill" data-bs-target="#mockup-fb" type="button" style="font-size: 0.75rem;">
                                        <i class="bi bi-facebook"></i>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link py-0 px-2 btn-sm text-white" id="p-tt-tab" data-bs-toggle="pill" data-bs-target="#mockup-tt" type="button" style="font-size: 0.75rem;">
                                        <i class="bi bi-tiktok"></i>
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body p-3 bg-light">
                            <div class="tab-content" id="mockupTabContent">
                                <!-- Instagram Mockup -->
                                <div class="tab-pane fade show active" id="mockup-insta" role="tabpanel">
                                    <div class="card border shadow-sm mx-auto bg-white" style="max-width: 380px; border-radius: 12px; overflow: hidden;">
                                        <!-- Header -->
                                        <div class="d-flex align-items-center p-2 border-bottom">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-2" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                                {{ substr(Auth::user()->business->name ?? 'B', 0, 1) }}
                                            </div>
                                            <div class="overflow-hidden flex-grow-1">
                                                <div class="fw-bold text-dark small text-truncate">{{ Str::slug(Auth::user()->business->name ?? 'mybusiness') }}</div>
                                                <div class="text-muted" style="font-size: 0.65rem;">Sponsored · Official</div>
                                            </div>
                                            <i class="bi bi-three-dots text-muted"></i>
                                        </div>

                                        <!-- Media Display -->
                                        <div style="background-color: #111; min-height: 220px;" class="d-flex align-items-center justify-content-center text-secondary">
                                            <img id="mockupImageInsta" src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80" alt="Preview" class="w-100 object-fit-cover" style="max-height: 280px;">
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="p-2 d-flex justify-content-between align-items-center text-dark fs-5">
                                            <div class="d-flex gap-3">
                                                <i class="bi bi-heart"></i>
                                                <i class="bi bi-chat"></i>
                                                <i class="bi bi-send"></i>
                                            </div>
                                            <i class="bi bi-bookmark"></i>
                                        </div>

                                        <!-- Caption -->
                                        <div class="px-2 pb-2">
                                            <div class="fw-bold small mb-1" style="font-size: 0.75rem;">142 likes</div>
                                            <div class="small text-dark" style="font-size: 0.8rem;">
                                                <span class="fw-bold me-1">{{ Str::slug(Auth::user()->business->name ?? 'mybusiness') }}</span>
                                                <span id="mockupCaptionInsta">Write caption to see preview here...</span>
                                            </div>
                                            <div class="text-primary mt-1" style="font-size: 0.72rem;" id="mockupHashtagsInsta">#growth #business</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- LinkedIn Mockup -->
                                <div class="tab-pane fade" id="mockup-li" role="tabpanel">
                                    <div class="card border shadow-sm mx-auto bg-white p-3" style="max-width: 380px; border-radius: 8px;">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                                {{ substr(Auth::user()->business->name ?? 'B', 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold small text-dark">{{ Auth::user()->business->name ?? 'Business Name' }}</h6>
                                                <span class="text-muted" style="font-size: 0.65rem;">1,250 followers · Just now · 🌐</span>
                                            </div>
                                        </div>
                                        <p class="small text-dark mb-2" id="mockupCaptionLi" style="font-size: 0.8rem; white-space: pre-line;">Write caption to preview LinkedIn post...</p>
                                        <img id="mockupImageLi" src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80" alt="Preview" class="w-100 rounded-1 object-fit-cover mb-2" style="max-height: 200px;">
                                        <div class="border-top pt-2 d-flex justify-content-around text-secondary small">
                                            <span><i class="bi bi-hand-thumbs-up me-1"></i>Like</span>
                                            <span><i class="bi bi-chat-text me-1"></i>Comment</span>
                                            <span><i class="bi bi-repeat me-1"></i>Repost</span>
                                            <span><i class="bi bi-send me-1"></i>Send</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Facebook Mockup -->
                                <div class="tab-pane fade" id="mockup-fb" role="tabpanel">
                                    <div class="card border shadow-sm mx-auto bg-white p-3" style="max-width: 380px; border-radius: 8px;">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                                <i class="bi bi-facebook"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold small text-dark">{{ Auth::user()->business->name ?? 'Business Name' }}</h6>
                                                <span class="text-muted" style="font-size: 0.65rem;">Sponsored · 🌍 Public</span>
                                            </div>
                                        </div>
                                        <p class="small text-dark mb-2" id="mockupCaptionFb" style="font-size: 0.8rem; white-space: pre-line;">Facebook post copy preview...</p>
                                        <img id="mockupImageFb" src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80" alt="Preview" class="w-100 rounded-1 object-fit-cover mb-2" style="max-height: 200px;">
                                        <div class="border-top pt-2 d-flex justify-content-around text-secondary small">
                                            <span><i class="bi bi-hand-thumbs-up me-1"></i>Like</span>
                                            <span><i class="bi bi-chat me-1"></i>Comment</span>
                                            <span><i class="bi bi-share me-1"></i>Share</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- TikTok Mockup -->
                                <div class="tab-pane fade" id="mockup-tt" role="tabpanel">
                                    <div class="card border shadow-sm mx-auto bg-dark text-white p-3 position-relative" style="max-width: 320px; border-radius: 16px; min-height: 400px; background-size: cover; background-position: center;" id="mockupBgTt">
                                        <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background: linear-gradient(transparent, rgba(0,0,0,0.85));">
                                            <div class="fw-bold small mb-1">{{ '@' . Str::slug(Auth::user()->business->name ?? 'mybiz') }}</div>
                                            <p class="small text-white-50 mb-1" id="mockupCaptionTt" style="font-size: 0.75rem;">TikTok caption preview...</p>
                                            <div class="text-info small" id="mockupHashtagsTt" style="font-size: 0.7rem;">#tiktok #viral</div>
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
</div>

<!-- JavaScript for Dynamic Interactions and AI -->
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
    const title = document.getElementById('titleInput').value;
    const caption = document.getElementById('captionInput').value;
    const hashtags = document.getElementById('hashtagsInput').value;

    document.getElementById('captionCharCount').textContent = `${caption.length} characters`;

    const displayCaption = caption || title || 'Write caption to see preview here...';
    document.getElementById('mockupCaptionInsta').textContent = displayCaption.substring(0, 150) + (displayCaption.length > 150 ? '... more' : '');
    document.getElementById('mockupCaptionLi').textContent = displayCaption;
    document.getElementById('mockupCaptionFb').textContent = displayCaption;
    document.getElementById('mockupCaptionTt').textContent = displayCaption.substring(0, 100);

    document.getElementById('mockupHashtagsInsta').textContent = hashtags;
    document.getElementById('mockupHashtagsTt').textContent = hashtags;
}

function handleManualImageUrl(url) {
    if (url && url.startsWith('http')) {
        document.getElementById('mediaUrlField').value = url;
        document.getElementById('imagePreviewEl').src = url;
        document.getElementById('imagePreviewContainer').style.display = 'block';

        // Update mockups
        document.getElementById('mockupImageInsta').src = url;
        document.getElementById('mockupImageLi').src = url;
        document.getElementById('mockupImageFb').src = url;
        document.getElementById('mockupBgTt').style.backgroundImage = `url('${url}')`;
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
            document.getElementById('mockupBgTt').style.backgroundImage = `url('${dataUrl}')`;
        };
        reader.readAsDataURL(file);
    }
}

function clearSelectedMedia() {
    document.getElementById('mediaFileInput').value = '';
    document.getElementById('manualImageUrlInput').value = '';
    document.getElementById('mediaUrlField').value = '';
    document.getElementById('imagePreviewContainer').style.display = 'none';
}

function triggerAiSocialGeneration() {
    const topic = document.getElementById('aiTopicInput').value.trim();
    const tone = document.getElementById('aiToneInput').value;
    const date = document.getElementById('scheduledDateField').value;

    // Selected platforms
    const selectedPlatforms = [];
    document.querySelectorAll('.platform-checkbox:checked').forEach(cb => {
        selectedPlatforms.push(cb.value);
    });

    const btn = document.getElementById('aiGenerateBtn');
    const loading = document.getElementById('aiLoadingIndicator');

    btn.disabled = true;
    loading.classList.remove('d-none');

    fetch('{{ route("business.social-posts.generate_ai") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            topic: topic,
            tone: tone,
            scheduled_date: date,
            platforms: selectedPlatforms
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network error during generation');
        }
        return response.json();
    })
    .then(result => {
        btn.disabled = false;
        loading.classList.add('d-none');

        if (result.status === 'success' && result.data) {
            const data = result.data;

            // Fill Form fields
            document.getElementById('titleInput').value = data.title || '';
            document.getElementById('captionInput').value = data.caption || '';
            document.getElementById('hashtagsInput').value = data.hashtags || '';
            document.getElementById('aiGeneratedField').value = '1';

            if (data.media_url) {
                document.getElementById('mediaUrlField').value = data.media_url;
                document.getElementById('manualImageUrlInput').value = data.media_url;
                document.getElementById('imagePreviewEl').src = data.media_url;
                document.getElementById('imagePreviewContainer').style.display = 'block';

                document.getElementById('mockupImageInsta').src = data.media_url;
                document.getElementById('mockupImageLi').src = data.media_url;
                document.getElementById('mockupImageFb').src = data.media_url;
                document.getElementById('mockupBgTt').style.backgroundImage = `url('${data.media_url}')`;
            }

            updateLivePreview();
        } else {
            alert('AI generation failed: ' + (result.message || 'Unknown error'));
        }
    })
    .catch(err => {
        btn.disabled = false;
        loading.classList.add('d-none');
        alert('Error generating post: ' + err.message);
    });
}

// Initial preview setup on load
document.addEventListener('DOMContentLoaded', function() {
    updateLivePreview();
});
</script>
@endsection
