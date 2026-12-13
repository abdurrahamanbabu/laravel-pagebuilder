<?php

declare (strict_types = 1);

namespace AbdurRahaman\PageBuilder\Http\Controllers\Admin;

use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Services\AssetManager;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AssetController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        protected AssetManager $assets
    ) {}

    /**
     * Upload an image for use in the page builder.
     */
    public function upload(Request $request): JsonResponse
    {
        $this->authorize('create', Page::class);

        $request->validate([
            'file' => [
                'required',
                'file',
                'max:' . config('pagebuilder.security.max_upload_size', 5120),
                'mimetypes:' . implode(',', config('pagebuilder.security.allowed_mimes', [
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                    'image/gif',
                ])),
            ],
        ]);

        try {
            $url = $this->assets->storeImage($request->file('file'));
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'url'     => $url,
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $this->authorize('create', Page::class);

        $data = $request->validate([
            'url' => ['required', 'string', 'max:1000'],
        ]);

        $deleted = $this->assets->delete($data['url']);

        return response()->json([
            'success' => $deleted,
        ]);
    }
}
