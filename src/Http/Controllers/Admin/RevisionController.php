<?php

declare (strict_types = 1);

namespace AbdurRahaman\PageBuilder\Http\Controllers\Admin;

use AbdurRahaman\PageBuilder\Actions\RenderPageAction;
use AbdurRahaman\PageBuilder\Actions\SaveRevisionAction;
use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Models\PageRevision;
use AbdurRahaman\PageBuilder\Services\CacheService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RevisionController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        protected SaveRevisionAction $saveRevision,
        protected RenderPageAction $renderPage,
        protected CacheService $cache
    ) {}

    public function index(Page $page): View | JsonResponse
    {
        $this->authorize('view', $page);

        $revisions = $page->revisions()->with('user')->limit(50)->get();

        if (request()->expectsJson()) {
            return response()->json([
                'revisions' => $revisions->map(fn(PageRevision $r) => [
                    'id'         => $r->id,
                    'note'       => $r->note,
                    'user'       => $r->user?->name ?? 'System',
                    'created_at' => $r->created_at?->toIso8601String(),
                ]),
            ]);
        }

        return view('pagebuilder::admin.revisions.index', [
            'page'      => $page,
            'revisions' => $revisions,
        ]);
    }

    public function show(Page $page, PageRevision $revision): JsonResponse
    {
        $this->authorize('view', $page);
        abort_unless($revision->page_id === $page->id, 404);

        return response()->json([
            'id'         => $revision->id,
            'content'    => $revision->content,
            'note'       => $revision->note,
            'created_at' => $revision->created_at?->toIso8601String(),
        ]);
    }

    /**
     * Restore a revision as the current page content.
     */
    public function restore(Request $request, Page $page, PageRevision $revision): JsonResponse | RedirectResponse
    {
        $this->authorize('update', $page);
        abort_unless($revision->page_id === $page->id, 404);

        DB::transaction(function () use ($page, $revision, $request) {
            // Snapshot current state before restore
            $this->saveRevision->execute($page, $request->user()?->id, 'Before restoring revision #' . $revision->id);

            $page->content          = $revision->content;
            $page->rendered_content = null;
            $page->save();

            $this->cache->forget($page);
            $this->renderPage->store($page);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Revision restored.',
                'content' => $page->fresh()->content,
            ]);
        }

        return redirect()
            ->route('pagebuilder.pages.edit', $page)
            ->with('success', 'Revision restored successfully.');
    }
}
