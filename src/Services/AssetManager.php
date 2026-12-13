<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AssetManager
{
    public function __construct(
        protected string $disk = 'public',
        protected string $path = 'pagebuilder'
    ) {}

    /**
     * Store an uploaded image and return the public path.
     */
    public function storeImage(UploadedFile $file): string
    {
        $this->validateImage($file);

        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();

        $stored = $file->storeAs(
            $this->path . '/images',
            $filename,
            $this->disk
        );

        return Storage::disk($this->disk)->url($stored);
    }

    public function delete(string $path): bool
    {
        // Convert public URL back to storage path if needed
        $relative = str_replace(Storage::disk($this->disk)->url(''), '', $path);
        $relative = ltrim($relative, '/');

        if (Storage::disk($this->disk)->exists($relative)) {
            return Storage::disk($this->disk)->delete($relative);
        }

        return false;
    }

    protected function validateImage(UploadedFile $file): void
    {
        $maxKb = config('pagebuilder.security.max_upload_size', 5120);
        $allowed = config('pagebuilder.security.allowed_mimes', [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
        ]);

        if ($file->getSize() > ($maxKb * 1024)) {
            throw new \InvalidArgumentException(
                "File exceeds maximum allowed size of {$maxKb} KB."
            );
        }

        if (! in_array($file->getMimeType(), $allowed, true)) {
            throw new \InvalidArgumentException(
                'File type is not allowed.'
            );
        }
    }
}
