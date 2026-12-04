<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesPublicStorage
{
    /**
     * Store an uploaded image on the public disk and mirror it to base_path('storage') for shared hosting.
     */
    protected function storePublicImage(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, 'public');
        $this->syncToRootStorage($path);

        return $path;
    }

    protected function deletePublicImage(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk('public')->delete($path);
        $target = base_path('storage/' . ltrim($path, '/'));
        if (file_exists($target)) {
            @unlink($target);
        }
    }

    protected function syncToRootStorage(string $path): void
    {
        $source = storage_path('app/public/' . $path);
        $target = base_path('storage/' . $path);
        if (file_exists($source)) {
            @mkdir(dirname($target), 0777, true);
            @copy($source, $target);
        }
    }
}
