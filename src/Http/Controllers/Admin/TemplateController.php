<?php

declare (strict_types = 1);

namespace AbdurRahaman\PageBuilder\Http\Controllers\Admin;

use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Models\PageTemplate;
use AbdurRahaman\PageBuilder\Services\TemplateManager;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class TemplateController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected TemplateManager $templates
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Page::class);

        $type = $request->get('type');
        $list = $this->templates->all($type);

        return view('pagebuilder::admin.templates.index', [
            'templates' => $list,
            'type'      => $type,
        ]);
    }

    public function store(Request $request): JsonResponse | RedirectResponse
    {
        $this->authorize('create', Page::class);

        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'type'      => ['required', 'in:page,container,section'],
            'content'   => ['required', 'array'],
            'thumbnail' => ['nullable', 'string', 'max:500'],
            'is_global' => ['nullable', 'boolean'],
        ]);

        $data['user_id']   = $request->user()?->id;
        $data['is_global'] = (bool) ($data['is_global'] ?? false);

        $template = $this->templates->create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'template' => [
                    'id'   => $template->id,
                    'name' => $template->name,
                    'type' => $template->type,
                ],
            ], 201);
        }

        return redirect()
            ->route('pagebuilder.templates.index')
            ->with('success', 'Template saved.');
    }

    /**
     * Save current page (or selection) as a template from the editor.
     */
    public function storeFromPage(Request $request, Page $page): JsonResponse
    {
        $this->authorize('update', $page);

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'type'    => ['required', 'in:page,container,section'],
            'content' => ['required', 'array'],
        ]);

        $template = $this->templates->create([
            'name'      => $data['name'],
            'type'      => $data['type'],
            'content'   => $data['content'],
            'user_id'   => $request->user()?->id,
            'is_global' => false,
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Template created.',
            'template' => [
                'id'   => $template->id,
                'name' => $template->name,
                'type' => $template->type,
            ],
        ], 201);
    }

    public function show(PageTemplate $template): JsonResponse
    {
        $this->authorize('viewAny', Page::class);

        return response()->json([
            'id'      => $template->id,
            'name'    => $template->name,
            'type'    => $template->type,
            'content' => $template->content,
        ]);
    }

    public function destroy(PageTemplate $template): RedirectResponse | JsonResponse
    {
        $this->authorize('create', Page::class);

        $this->templates->delete($template);

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Template deleted.');
    }

    public function duplicate(PageTemplate $template): RedirectResponse | JsonResponse
    {
        $this->authorize('create', Page::class);

        $copy = $this->templates->duplicate($template);

        if (request()->expectsJson()) {
            return response()->json([
                'success'  => true,
                'template' => ['id' => $copy->id, 'name' => $copy->name],
            ]);
        }

        return back()->with('success', 'Template duplicated.');
    }
}
