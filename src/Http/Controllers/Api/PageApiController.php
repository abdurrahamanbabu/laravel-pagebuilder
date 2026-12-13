<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Http\Controllers\Api;

use AbdurRahaman\PageBuilder\Actions\RenderPageAction;
use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Optional JSON API for headless / mobile clients.
 * Disabled unless config('pagebuilder.api.enabled') is true.
 */
class PageApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $pages = Page::query()
            ->published()
            ->when($request->get('q'), fn ($q, $term) => $q->search($term))
            ->latest('published_at')
            ->paginate(min(50, (int) $request->get('per_page', 15)));

        return response()->json([
            'data' => $pages->getCollection()->map(fn (Page $p) => $this->summary($p)),
            'meta' => [
                'current_page' => $pages->currentPage(),
                'last_page'    => $pages->lastPage(),
                'total'        => $pages->total(),
            ],
        ]);
    }

    public function show(string $slug, RenderPageAction $render): JsonResponse
    {
        $page = Page::query()->published()->where('slug', $slug)->firstOrFail();

        return response()->json([
            'data' => [
                'id'               => $page->id,
                'title'            => $page->title,
                'slug'             => $page->slug,
                'seo_title'        => $page->seo_title,
                'seo_description'  => $page->seo_description,
                'seo_keywords'     => $page->seo_keywords,
                'published_at'     => $page->published_at?->toIso8601String(),
                'content'          => $page->content,
                'html'             => $render->execute($page, true),
            ],
        ]);
    }

    protected function summary(Page $page): array
    {
        return [
            'id'           => $page->id,
            'title'        => $page->title,
            'slug'         => $page->slug,
            'seo_title'    => $page->seo_title,
            'published_at' => $page->published_at?->toIso8601String(),
        ];
    }
}
