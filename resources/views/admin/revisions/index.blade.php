<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revisions – {{ $page->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f4f6f9}</style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Revisions</h1>
            <p class="text-muted mb-0">{{ $page->title }}</p>
        </div>
        <a href="{{ route('pagebuilder.pages.edit', $page) }}" class="btn btn-outline-secondary">Back to Editor</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Note</th>
                    <th>User</th>
                    <th>Date</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($revisions as $revision)
                    <tr>
                        <td>{{ $revision->id }}</td>
                        <td>{{ $revision->note ?? '—' }}</td>
                        <td>{{ $revision->user?->name ?? 'System' }}</td>
                        <td>{{ $revision->created_at?->format('Y-m-d H:i') }}</td>
                        <td class="text-end">
                            <form method="POST"
                                  action="{{ route('pagebuilder.pages.revisions.restore', [$page, $revision]) }}"
                                  onsubmit="return confirm('Restore this revision? Current content will be saved as a new revision first.')">
                                @csrf
                                <button class="btn btn-sm btn-primary">Restore</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No revisions yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
