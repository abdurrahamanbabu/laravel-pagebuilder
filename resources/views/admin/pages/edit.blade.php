<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Page – {{ $page->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .editor-placeholder {
            border: 2px dashed #adb5bd;
            border-radius: 8px;
            background: #fff;
            min-height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Edit: {{ $page->title }}</h1>
            <p class="text-muted mb-0">
                Status:
                <span class="badge {{ $page->status === 'published' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($page->status) }}
                </span>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pagebuilder.pages.index') }}" class="btn btn-outline-secondary">Back to list</a>
            @if($page->status === 'draft')
                <form method="POST" action="{{ route('pagebuilder.pages.publish', $page) }}">
                    @csrf
                    <button type="submit" class="btn btn-success">Publish</button>
                </form>
            @else
                <form method="POST" action="{{ route('pagebuilder.pages.unpublish', $page) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">Unpublish</button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <strong>Visual Editor</strong>
                    <span class="badge bg-warning text-dark ms-2">Coming in Phase 2</span>
                </div>
                <div class="card-body">
                    <div class="editor-placeholder">
                        <div class="text-center">
                            <p class="mb-1 fw-semibold">Visual Drag & Drop Editor</p>
                            <p class="small mb-0">The full Elementor-style editor will be built in Phase 2.</p>
                            <p class="small text-muted mt-2">For now you can manage page meta data on the right.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <strong>Current Content Structure (JSON)</strong>
                </div>
                <div class="card-body">
                    <pre class="bg-light p-3 rounded small mb-0" style="max-height: 300px; overflow: auto;">{{ json_encode($page->content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <strong>Page Settings</strong>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pagebuilder.pages.update', $page) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" name="title" id="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $page->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" name="slug" id="slug"
                                   class="form-control @error('slug') is-invalid @enderror"
                                   value="{{ old('slug', $page->slug) }}">
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="draft" @selected(old('status', $page->status) === 'draft')>Draft</option>
                                <option value="published" @selected(old('status', $page->status) === 'published')>Published</option>
                            </select>
                        </div>

                        <hr>

                        <h6 class="text-muted mb-3">SEO</h6>

                        <div class="mb-3">
                            <label for="seo_title" class="form-label">SEO Title</label>
                            <input type="text" name="seo_title" id="seo_title"
                                   class="form-control"
                                   value="{{ old('seo_title', $page->seo_title) }}">
                        </div>

                        <div class="mb-3">
                            <label for="seo_description" class="form-label">SEO Description</label>
                            <textarea name="seo_description" id="seo_description"
                                      class="form-control" rows="3">{{ old('seo_description', $page->seo_description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="seo_keywords" class="form-label">SEO Keywords</label>
                            <input type="text" name="seo_keywords" id="seo_keywords"
                                   class="form-control"
                                   value="{{ old('seo_keywords', $page->seo_keywords) }}">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
