<?php

declare (strict_types = 1);

namespace AbdurRahaman\PageBuilder\Http\Controllers\Admin;

use AbdurRahaman\PageBuilder\Actions\CreatePageAction;
use AbdurRahaman\PageBuilder\Actions\DuplicatePageAction;
use AbdurRahaman\PageBuilder\Actions\PublishPageAction;
use AbdurRahaman\PageBuilder\Actions\UpdatePageAction;
use AbdurRahaman\PageBuilder\Http\Requests\StorePageRequest;
use AbdurRahaman\PageBuilder\Http\Requests\UpdatePageRequest;
use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class PageController extends Controller
{
    use AuthorizesRequests;
    public function __construct()
    {
        $this->authorizeResource(Page::class, 'page');
    }

    public function index(Request $request): View
    {
        $pages = Page::query()
            ->search($request->get('q'))
            ->when($request->get('status'), fn($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(config('pagebuilder.pagination.per_page', 15))
            ->withQueryString();

        return view('pagebuilder::admin.pages.index', compact('pages'));
    }

    public function create(): View
    {
        return view('pagebuilder::admin.pages.create');
    }

    public function store(StorePageRequest $request, CreatePageAction $action): RedirectResponse
    {
        $page = $action->execute(
            $request->validated(),
            $request->user()?->id
        );

        return redirect()
            ->route('pagebuilder.pages.edit', $page)
            ->with('success', 'Page created successfully. You can now design it.');
    }

    public function update(
        UpdatePageRequest $request,
        Page $page,
        UpdatePageAction $action
    ): RedirectResponse {
        $action->execute(
            $page,
            $request->validated(),
            $request->user()?->id
        );

        return redirect()
            ->route('pagebuilder.pages.edit', $page)
            ->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()
            ->route('pagebuilder.pages.index')
            ->with('success', 'Page moved to trash.');
    }

    public function publish(Page $page, PublishPageAction $action)
    {
        $this->authorize('publish', $page);

        $action->execute($page);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Page published successfully.',
                'status'  => 'published',
            ]);
        }

        return back()->with('success', 'Page published successfully.');
    }

    public function unpublish(Page $page, PublishPageAction $action)
    {
        $this->authorize('publish', $page);

        $action->unpublish($page);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Page unpublished.',
                'status'  => 'draft',
            ]);
        }

        return back()->with('success', 'Page unpublished.');
    }

    public function duplicate(Page $page, DuplicatePageAction $action): RedirectResponse
    {
        $this->authorize('create', Page::class);

        $copy = $action->execute($page, request()->user()?->id);

        return redirect()
            ->route('pagebuilder.pages.edit', $copy)
            ->with('success', 'Page duplicated successfully.');
    }
}
