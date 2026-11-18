@extends('layouts.business')

@section('title', 'Edit Blog: ' . $blog->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('business.blogs.show', $blog->id) }}" class="btn btn-light btn-sm border">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0">Edit Blog Article</h4>
                    <span class="text-secondary small">Publication Date: <strong>{{ $blog->published_date->format('M d, Y') }}</strong></span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('business.blogs.show', $blog->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-eye me-1"></i> Preview Article
                </a>
            </div>
        </div>

        <form action="{{ route('business.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="featured_image_url" id="featuredImageUrlField" value="{{ $blog->featured_image }}">

            <!-- Basic Details -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-file-text me-2"></i>Publication Date & Metadata</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Target Publication Date <span class="text-danger">*</span></label>
                            <input type="date" name="published_date" class="form-control" value="{{ old('published_date', $blog->published_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Article Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="titleInput" class="form-control" value="{{ old('title', $blog->title) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">URL Slug</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', $blog->slug) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">SEO Keywords</label>
                            <input type="text" name="seo_keywords" class="form-control" value="{{ old('seo_keywords', $blog->seo_keywords) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Short Summary / Meta Excerpt</label>
                            <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $blog->excerpt) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-image me-2"></i>Cover Image</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Upload New Image</label>
                            <input type="file" name="image_file" class="form-control" accept="image/*" onchange="previewUploadImage(this)">
                            <small class="text-muted">Leave empty to keep existing image.</small>
                        </div>
                        <div class="col-md-5 text-center">
                            <div class="p-2 border rounded bg-light">
                                @if($blog->image_url)
                                    <img id="imagePreviewImg" src="{{ $blog->image_url }}" alt="Cover" class="img-fluid rounded" style="max-height: 140px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">No image uploaded</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rich Text Editor Body -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-pencil me-2"></i>Article Content Body</h6>
                    <small class="text-muted">Quill Rich Text Editor</small>
                </div>
                <div class="card-body">
                    <textarea name="content" id="contentHiddenInput" class="d-none" required>{{ old('content', $blog->content) }}</textarea>
                    <div id="quillEditor" style="height: 380px;" class="bg-white"></div>
                </div>
            </div>

            <!-- Status & Website Upload Post -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-globe me-2"></i>Status & Website Upload Post Settings</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Editorial Status</label>
                            <select name="status" class="form-select" required>
                                <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="scheduled" {{ old('status', $blog->status) === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <div class="form-check form-switch p-3 border rounded bg-light mt-md-3">
                                <input class="form-check-input ms-0 me-3" type="checkbox" name="is_posted_on_website" value="1" id="postedWebsiteCheck" {{ $blog->is_posted_on_website ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-dark" for="postedWebsiteCheck">
                                    <i class="bi bi-check-circle-fill text-success me-1"></i> Mark as Uploaded / Posted on Website
                                </label>
                                <p class="text-secondary small mb-0 ms-5">
                                    Status: {{ $blog->is_posted_on_website ? 'Currently Marked as Posted (Live on Website)' : 'Currently Pending Upload to live website' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="d-flex justify-content-end mb-5">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold shadow-sm" onclick="syncQuillBeforeSubmit()">
                    <i class="bi bi-save me-1"></i> Save Changes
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
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
