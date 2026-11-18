@extends('layouts.business')

@section('title', 'Create Blog Post')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-pencil-square text-primary me-2"></i>Create Blog Post (Date-Wise)</h4>
                <p class="text-secondary small mb-0">Write manually or generate complete SEO articles with OpenAI.</p>
            </div>
            <a href="{{ route('business.blogs.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Blog List
            </a>
        </div>

        <!-- Mode Selector / AI Generator Banner -->
        <div class="card mb-4 border-primary shadow-sm bg-primary bg-opacity-10">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-primary px-3 py-1">OPTION B</span>
                            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-magic text-warning me-1"></i> Instant AI Content Generator</h5>
                        </div>
                        <p class="text-secondary small mb-0">
                            Enter an optional keyword or topic and let OpenAI generate the SEO Title, Excerpt, Cover Image, and full HTML Article directly into the form.
                        </p>
                    </div>
                </div>

                <div class="row g-2 mt-3 align-items-center">
                    <div class="col-md-7">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-lightbulb text-warning"></i></span>
                            <input type="text" id="aiTopicInput" class="form-control" placeholder="e.g. 5 Cloud Cost Reduction Strategies, or leave blank to auto-pick from ICP">
                        </div>
                    </div>
                    <div class="col-md-5 d-flex gap-2">
                        <button type="button" id="aiGenerateBtn" class="btn btn-primary fw-semibold flex-grow-1" onclick="triggerAiGeneration()">
                            <i class="bi bi-robot me-1"></i> Generate with AI & Fill Form
                        </button>
                    </div>
                </div>
                <div id="aiLoadingIndicator" class="small text-primary mt-2 d-none">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                    OpenAI is researching and crafting your blog article, SEO metadata, and cover image...
                </div>
            </div>
        </div>

        <!-- Main Blog Form -->
        <form action="{{ route('business.blogs.store') }}" method="POST" enctype="multipart/form-data" id="blogForm">
            @csrf
            <input type="hidden" name="ai_generated" id="aiGeneratedField" value="0">
            <input type="hidden" name="featured_image_url" id="featuredImageUrlField" value="">

            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-file-text me-2"></i>1. Publication Date & Title</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Target Publication Date <span class="text-danger">*</span></label>
                            <input type="date" name="published_date" id="publishedDateField" class="form-control" value="{{ old('published_date', $defaultDate) }}" required>
                            <small class="text-muted">Organize and schedule blogs date-wise.</small>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Blog Article Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="titleInput" class="form-control" placeholder="e.g. Navigating Multi-Cloud Migration in 2026: An Executive Guide" value="{{ old('title') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">URL Slug (Auto-generated if blank)</label>
                            <input type="text" name="slug" id="slugInput" class="form-control" placeholder="navigating-multi-cloud-migration-2026" value="{{ old('slug') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">SEO Focus Keywords (Comma-separated)</label>
                            <input type="text" name="seo_keywords" id="seoKeywordsInput" class="form-control" placeholder="Cloud Migration, AWS, Kubernetes, DevOps" value="{{ old('seo_keywords') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Short Summary / Meta Excerpt</label>
                            <textarea name="excerpt" id="excerptInput" class="form-control" rows="2" placeholder="Brief 1-2 sentence preview description for search engines and social cards...">{{ old('excerpt') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Image Section -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-image me-2"></i>2. Featured Cover Image</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Upload Image File (PNG, JPG, WebP)</label>
                            <input type="file" name="image_file" id="imageFileInput" class="form-control" accept="image/*" onchange="previewUploadImage(this)">
                            <small class="text-muted">Or keep AI generated cover image below.</small>
                        </div>
                        <div class="col-md-5 text-center">
                            <div id="imagePreviewContainer" class="p-2 border rounded bg-light d-flex align-items-center justify-content-center" style="min-height: 120px;">
                                <div id="imagePreviewPlaceholder" class="text-muted small">
                                    <i class="bi bi-card-image fs-1 d-block text-secondary opacity-50"></i>
                                    Image preview will appear here
                                </div>
                                <img id="imagePreviewImg" src="" alt="Preview" class="img-fluid rounded d-none" style="max-height: 140px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Rich Text Editor Section -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-pencil me-2"></i>3. Blog Content & Article Body</h6>
                    <small class="text-muted">Visual Rich Text Editor</small>
                </div>
                <div class="card-body">
                    <!-- Hidden input to submit with form -->
                    <textarea name="content" id="contentHiddenInput" class="d-none" required>{{ old('content') }}</textarea>

                    <!-- Quill Editor Container -->
                    <div id="quillEditor" style="height: 380px;" class="bg-white"></div>
                </div>
            </div>

            <!-- Status & Website Upload Post Settings -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-globe me-2"></i>4. Publication & Website Posting Status</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Editorial Status</label>
                            <select name="status" class="form-select" required>
                                <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <div class="form-check form-switch p-3 border rounded bg-light mt-md-3">
                                <input class="form-check-input ms-0 me-3" type="checkbox" name="is_posted_on_website" value="1" id="postedWebsiteCheck">
                                <label class="form-check-label fw-bold text-dark" for="postedWebsiteCheck">
                                    <i class="bi bi-check-circle-fill text-success me-1"></i> Mark as Uploaded / Posted on Website
                                </label>
                                <p class="text-secondary small mb-0 ms-5">
                                    Check this box once you have uploaded/published this article to your live company website or CMS.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-end mb-5">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold shadow-sm" onclick="syncQuillBeforeSubmit()">
                    <i class="bi bi-check2-all me-1"></i> Save Blog Post
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let quillInstance;

document.addEventListener('DOMContentLoaded', function () {
    quillInstance = new Quill('#quillEditor', {
        theme: 'snow',
        placeholder: 'Write your authoritative B2B blog post here, or use the "Generate with AI" button above to craft it automatically...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike', 'blockquote'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link', 'clean']
            ]
        }
    });

    const initialContent = document.getElementById('contentHiddenInput').value;
    if (initialContent) {
        quillInstance.root.innerHTML = initialContent;
    }
});

function syncQuillBeforeSubmit() {
    if (quillInstance) {
        document.getElementById('contentHiddenInput').value = quillInstance.root.innerHTML;
    }
}

function previewUploadImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById('imagePreviewImg');
            previewImg.src = e.target.result;
            previewImg.classList.remove('d-none');
            document.getElementById('imagePreviewPlaceholder').classList.add('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function triggerAiGeneration() {
    const topic = document.getElementById('aiTopicInput').value;
    const targetDate = document.getElementById('publishedDateField').value;
    const generateBtn = document.getElementById('aiGenerateBtn');
    const loadingIndicator = document.getElementById('aiLoadingIndicator');

    generateBtn.disabled = true;
    loadingIndicator.classList.remove('d-none');

    fetch("{{ route('business.blogs.generate_ai') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            topic: topic,
            target_date: targetDate
        })
    })
    .then(res => res.json())
    .then(response => {
        generateBtn.disabled = false;
        loadingIndicator.classList.add('d-none');

        if (response.success && response.data) {
            const data = response.data;

            // Populate all fillable fields
            document.getElementById('titleInput').value = data.title || '';
            document.getElementById('excerptInput').value = data.excerpt || '';
            document.getElementById('seoKeywordsInput').value = data.seo_keywords || '';
            document.getElementById('aiGeneratedField').value = '1';

            // Populate Quill Editor
            if (quillInstance && data.content) {
                quillInstance.root.innerHTML = data.content;
                document.getElementById('contentHiddenInput').value = data.content;
            }

            // Populate Image
            if (data.featured_image_url) {
                document.getElementById('featuredImageUrlField').value = data.featured_image_url;
                const previewImg = document.getElementById('imagePreviewImg');
                previewImg.src = data.featured_image_url;
                previewImg.classList.remove('d-none');
                document.getElementById('imagePreviewPlaceholder').classList.add('d-none');
            }

            // Smooth scroll down to review
            document.getElementById('titleInput').scrollIntoView({ behavior: 'smooth' });
        } else {
            alert('Failed to generate AI blog article. Please retry.');
        }
    })
    .catch(err => {
        generateBtn.disabled = false;
        loadingIndicator.classList.add('d-none');
        alert('Server connection error while generating blog content.');
    });
}
</script>
@endsection
