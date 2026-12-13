<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Http\Controllers\Frontend;

use AbdurRahaman\PageBuilder\Actions\RenderPageAction;
use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        protected RenderPageAction $renderPage
    ) {}

    public function show(string $slug): View
    {
        $page = Page::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $layout  = config('pagebuilder.frontend.layout', 'layouts.master');
        $section = config('pagebuilder.frontend.section', 'content');

        $content = $this->renderPage->execute($page, useCache: true);

        view()->share('page', $page);

        return view('pagebuilder::frontend.page', [
            'page'    => $page,
            'content' => $content,
            'layout'  => $layout,
            'section' => $section,
        ]);
    }
}
