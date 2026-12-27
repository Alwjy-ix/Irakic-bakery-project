<?php

namespace App\Services;

use App\Support\CloudinaryImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public function store(UploadedFile $file, string $directory): string
    {
        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        $uploadPreset = env('CLOUDINARY_UPLOAD_PRESET');

        if ($cloudName && $uploadPreset) {
            $response = Http::attach(
                'file',
                fopen($file->getRealPath(), 'rb'),
                $file->getClientOriginalName()
            )->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
                'upload_preset' => $uploadPreset,
                'folder' => $directory,
            ]);

            if (! $response->successful()) {
                throw new \RuntimeException('Cloudinary upload failed: '.$response->body());
            }

            $publicId = $response->json('public_id');
            $format = $response->json('format');

            if (! is_string($publicId) || ! is_string($format)) {
                throw new \RuntimeException('Cloudinary upload response did not contain public_id and format.');
            }

            return 'cloudinary://'.rawurlencode($publicId).'|'.$format;
        }

        return $file->store($directory, 'public');
    }

    public function replace(UploadedFile $file, ?string $oldPath, string $directory): string
    {
        $newPath = $this->store($file, $directory);

        if ($oldPath && $oldPath !== $newPath) {
            $this->delete($oldPath);
        }

        return $newPath;
    }

    public function delete(?string $path): void
    {
        if ($path && CloudinaryImage::isCloudinary($path)) {
            $cloudName = env('CLOUDINARY_CLOUD_NAME');
            $apiKey = env('CLOUDINARY_API_KEY');
            $apiSecret = env('CLOUDINARY_API_SECRET');
            $publicId = CloudinaryImage::publicId($path);

            if ($cloudName && $apiKey && $apiSecret && $publicId) {
                $timestamp = (string) time();
                $signature = sha1("public_id={$publicId}&timestamp={$timestamp}{$apiSecret}");

                Http::asForm()->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/destroy", [
                    'public_id' => $publicId,
                    'timestamp' => $timestamp,
                    'api_key' => $apiKey,
                    'signature' => $signature,
                ]);
            }

            return;
        }

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
