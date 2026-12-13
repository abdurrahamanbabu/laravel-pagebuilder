<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pages – Page Builder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .page-card { transition: box-shadow .15s; }
        .page-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        .badge-draft { background: #6c757d; }
        .badge-published { background: #198754; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Pages</h1>
            <p class="text-muted mb-0">Manage your visual pages</p>
        </div>
        <a href="{{ route('pagebuilder.pages.create') }}" class="btn btn-primary">
            + New Page
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search pages...">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                        <option value="published" @selected(request('status') === 'published')>Published</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-secondary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    @if($pages->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="text-muted">No pages yet</h5>
                <p class="text-muted mb-3">Create your first page to get started.</p>
                <a href="{{ route('pagebuilder.pages.create') }}" class="btn btn-primary">Create Page</a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($pages as $page)
                <div class="col-md-6 col-lg-4">
                    <div class="card page-card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">
                                    <a href="{{ route('pagebuilder.pages.edit', $page) }}"
                                       class="text-decoration-none text-dark">
                                        {{ $page->title }}
                                    </a>
                                </h5>
                                <span class="badge {{ $page->status === 'published' ? 'badge-published' : 'badge-draft' }}">
                                    {{ ucfirst($page->status) }}
                                </span>
                            </div>
                            <p class="text-muted small mb-2">
                                /{{ $page->slug }}
                            </p>
                            <p class="text-muted small mb-3">
                                Updated {{ $page->updated_at->diffForHumans() }}
                            </p>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('pagebuilder.pages.edit', $page) }}"
                                   class="btn btn-sm btn-outline-primary">Edit</a>

                                @if($page->status === 'draft')
                                    <form method="POST" action="{{ route('pagebuilder.pages.publish', $page) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Publish</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('pagebuilder.pages.unpublish', $page) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Unpublish</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('pagebuilder.pages.duplicate', $page) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Duplicate</button>
                                </form>

                                <form method="POST" action="{{ route('pagebuilder.pages.destroy', $page) }}"
                                      onsubmit="return confirm('Move this page to trash?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $pages->links() }}
        </div>
    @endif
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
