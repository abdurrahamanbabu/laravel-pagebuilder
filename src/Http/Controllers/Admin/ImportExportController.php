<?php

declare (strict_types = 1);

namespace AbdurRahaman\PageBuilder\Http\Controllers\Admin;

use AbdurRahaman\PageBuilder\Actions\CreatePageAction;
use AbdurRahaman\PageBuilder\Actions\RenderPageAction;
use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Support\JsonContentValidator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImportExportController extends Controller
{
    use AuthorizesRequests;
    /**
     * Export a page as downloadable JSON.
     */
    public function export(Page $page): StreamedResponse
    {
        $this->authorize('view', $page);

        $payload = [
            'format'         => 'abdur-rahaman/laravel-pagebuilder',
            'format_version' => '1.0',
            'exported_at'    => now()->toIso8601String(),
            'page'           => [
                'title'           => $page->title,
                'slug'            => $page->slug,
                'status'          => $page->status,
                'seo_title'       => $page->seo_title,
                'seo_description' => $page->seo_description,
                'seo_keywords'    => $page->seo_keywords,
                'content'         => $page->content,
            ],
        ];

        $filename = Str::slug($page->slug ?: $page->title) . '-export.json';

        return response()->streamDownload(function () use ($payload) {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    /**
     * Import a page from JSON (creates a new draft page).
     */
    public function import(Request $request, CreatePageAction $create, RenderPageAction $render): JsonResponse
    {
        $this->authorize('create', Page::class);

        $data = $request->validate([
            'file'    => ['required_without:payload', 'file', 'mimes:json,txt', 'max:2048'],
            'payload' => ['required_without:file', 'array'],
        ]);

        if ($request->hasFile('file')) {
            $raw     = file_get_contents($request->file('file')->getRealPath());
            $payload = json_decode($raw ?: '', true);
            if (! is_array($payload)) {
                return response()->json(['success' => false, 'message' => 'Invalid JSON file.'], 422);
            }
        } else {
            $payload = $data['payload'];
        }

        $pageData = $payload['page'] ?? $payload;
        if (! is_array($pageData)) {
            return response()->json(['success' => false, 'message' => 'Invalid export format.'], 422);
        }

        $content = $pageData['content'] ?? ['version' => '1.0.0', 'elements' => []];
        try {
            $content = JsonContentValidator::validate(is_array($content) ? $content : []);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Content validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        }

        $title    = (string) ($pageData['title'] ?? 'Imported Page');
        $slugBase = Str::slug((string) ($pageData['slug'] ?? $title)) ?: 'imported-page';
        $slug     = $slugBase;
        $i        = 1;
        while (Page::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $i++;
        }

        $page = $create->execute([
            'title'           => $title,
            'slug'            => $slug,
            'status'          => 'draft',
            'seo_title'       => $pageData['seo_title'] ?? null,
            'seo_description' => $pageData['seo_description'] ?? null,
            'seo_keywords'    => $pageData['seo_keywords'] ?? null,
            'content'         => $content,
        ], $request->user()?->id);

        $render->store($page);

        return response()->json([
            'success' => true,
            'message' => 'Page imported as draft.',
            'page'    => [
                'id'    => $page->id,
                'title' => $page->title,
                'slug'  => $page->slug,
                'edit'  => route('pagebuilder.pages.edit', $page),
            ],
        ], 201);
    }
}
