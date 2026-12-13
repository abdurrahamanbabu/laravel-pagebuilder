<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Templates – Page Builder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f4f6f9}</style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Templates</h1>
            <p class="text-muted mb-0">Reusable page and section templates</p>
        </div>
        <a href="{{ route('pagebuilder.pages.index') }}" class="btn btn-outline-secondary">Back to Pages</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-4">
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="">All types</option>
                        <option value="page" @selected($type==='page')>Page</option>
                        <option value="container" @selected($type==='container')>Container</option>
                        <option value="section" @selected($type==='section')>Section</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    @if($templates->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <p class="mb-0">No templates yet. Save a page or container as a template from the editor.</p>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($templates as $template)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="card-title mb-1">{{ $template->name }}</h5>
                                <span class="badge bg-secondary">{{ $template->type }}</span>
                            </div>
                            <p class="text-muted small mb-3">
                                {{ $template->is_global ? 'Global' : 'Personal' }} ·
                                {{ $template->updated_at?->diffForHumans() }}
                            </p>
                            <div class="d-flex gap-2">
                                <form method="POST" action="{{ route('pagebuilder.templates.duplicate', $template) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary">Duplicate</button>
                                </form>
                                <form method="POST" action="{{ route('pagebuilder.templates.destroy', $template) }}"
                                      onsubmit="return confirm('Delete this template?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
</body>
</html>
