<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorageService
{
    /**
     * Store an uploaded image to Supabase Storage (when configured) or local public disk.
     */
    public function upload(UploadedFile $file, string $folder): string
    {
        $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_role_key');
        $bucket = (string) config('services.supabase.storage_bucket', 'portal-media');

        if ($supabaseUrl !== '' && $serviceKey !== '') {
            $extension = $file->getClientOriginalExtension() ?: 'jpg';
            $objectPath = trim($folder, '/').'/'.Str::uuid().'.'.$extension;
            $endpoint = "{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}";

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$serviceKey}",
                'apikey' => $serviceKey,
                'Content-Type' => $file->getMimeType() ?: 'application/octet-stream',
                'x-upsert' => 'true',
            ])->withBody($file->get(), $file->getMimeType() ?: 'application/octet-stream')
                ->post($endpoint);

            if ($response->successful()) {
                return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
            }
        }

        return $file->store($folder, 'public');
    }

    /**
     * Resolve a stored image path or URL to a browser-accessible URL.
     */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Delete a locally stored file if applicable.
     */
    public function delete(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
