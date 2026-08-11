<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AssetPool
{
    public function store(UploadedFile $file, int $accountId, string $collection): string
    {
        $collection = Str::slug($collection);
        $extension = strtolower($file->extension());
        $name = Str::uuid().'.'.$extension;
        return $file->storeAs("accounts/{$accountId}/{$collection}", $name, 'public');
    }

    public function delete(?string $path): void
    {
        if ($path && !str_contains($path, '..')) Storage::disk('public')->delete($path);
    }

    public function url(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }
}
