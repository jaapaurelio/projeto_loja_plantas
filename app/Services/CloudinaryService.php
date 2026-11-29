<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    private ?Cloudinary $cloudinary = null;
    private bool $configured = false;

    public function __construct()
    {
        $this->configure();
    }

    private function configure(): void
    {
        // Use CLOUDINARY_URL if available (includes SSL options for local dev)
        $cloudinaryUrl = env('CLOUDINARY_URL');

        if ($cloudinaryUrl) {
            $this->cloudinary = new Cloudinary($cloudinaryUrl);
            $this->configured = true;
            return;
        }

        // Fallback to individual config
        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        if (! $cloudName || ! $apiKey || ! $apiSecret) {
            $this->configured = false;
            return;
        }

        $config = [
            'cloud' => [
                'cloud_name' => $cloudName,
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
            ],
            'url' => [
                'secure' => config('services.cloudinary.secure', true),
            ],
        ];

        // Disable SSL verification in local/dev (Windows cURL fix)
        if (app()->environment('local')) {
            $config['curl'] = [
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ];
        }

        $this->cloudinary = new Cloudinary($config);

        $this->configured = true;
    }

    public function upload(UploadedFile $file, string $folder = 'plantas'): ?string
    {
        if (! $this->configured) {
            Log::warning('Cloudinary not configured, skipping upload');
            return null;
        }

        try {
            Log::info('Cloudinary upload attempt', ['folder' => $folder, 'file' => $file->getRealPath()]);
            $result = $this->cloudinary->uploadApi()->upload(
                $file->getRealPath(),
                [
                    'folder' => $folder,
                    'public_id' => uniqid('planta_'),
                    'overwrite' => true,
                    'resource_type' => 'image',
                ]
            );

            Log::info('Cloudinary upload success', ['url' => $result['secure_url'] ?? 'none']);
            return $result['secure_url'] ?? null;
        } catch (\Throwable $e) {
            Log::error('Cloudinary upload failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return null;
        }
    }

    public function delete(string $publicId): bool
    {
        if (! $this->configured) {
            return false;
        }

        try {
            $this->cloudinary->uploadApi()->destroy($publicId);
            return true;
        } catch (\Throwable $e) {
            Log::error('Cloudinary delete failed: ' . $e->getMessage());
            return false;
        }
    }

    public function isConfigured(): bool
    {
        return $this->configured;
    }
}