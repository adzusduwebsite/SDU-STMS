<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class FileStorageService
{
    public const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'png', 'jpg', 'jpeg'];

    public const MAX_BYTES = 10 * 1024 * 1024;

    /**
     * @return array{file_name: string, file_reference: string, file_size: int}
     */
    public function store(UploadedFile $file, string $folder = 'uploads'): array
    {
        if ($this->cloudinaryEnabled()) {
            try {
                $cloudinary = $this->cloudinary();
                $result = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                    'folder' => 'sdu-stms/'.trim($folder, '/'),
                    'resource_type' => 'auto',
                    'use_filename' => true,
                    'unique_filename' => true,
                ]);

                return [
                    'file_name' => $file->getClientOriginalName(),
                    'file_reference' => (string) ($result['secure_url'] ?? $result['url']),
                    'file_size' => (int) $file->getSize(),
                ];
            } catch (Throwable $exception) {
                Log::warning('Cloudinary upload failed; falling back to local storage.', [
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $this->storeLocal($file, $folder);
    }

    public function delete(?string $reference): void
    {
        if (! $reference) {
            return;
        }

        if (str_starts_with($reference, 'http://') || str_starts_with($reference, 'https://')) {
            if ($this->cloudinaryEnabled() && str_contains($reference, 'res.cloudinary.com')) {
                try {
                    $publicId = $this->cloudinaryPublicId($reference);
                    if ($publicId) {
                        $this->cloudinary()->uploadApi()->destroy($publicId, ['invalidate' => true]);
                    }
                } catch (Throwable $exception) {
                    Log::warning('Cloudinary delete failed.', ['error' => $exception->getMessage()]);
                }
            }

            return;
        }

        Storage::disk('public')->delete(ltrim($reference, '/'));
    }

    public static function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:'.(self::MAX_BYTES / 1024),
                'mimes:'.implode(',', self::ALLOWED_EXTENSIONS),
            ],
        ];
    }

    /**
     * @return array{file_name: string, file_reference: string, file_size: int}
     */
    private function storeLocal(UploadedFile $file, string $folder): array
    {
        $original = $file->getClientOriginalName();
        $extension = strtolower($file->getClientOriginalExtension());
        $name = Str::uuid()->toString().($extension ? '.'.$extension : '');
        $path = trim($folder, '/').'/'.$name;

        Storage::disk('public')->putFileAs(trim($folder, '/'), $file, $name);

        return [
            'file_name' => $original,
            'file_reference' => $path,
            'file_size' => (int) $file->getSize(),
        ];
    }

    private function cloudinaryEnabled(): bool
    {
        $config = config('services.cloudinary', []);

        return ! empty($config['url']) || (! empty($config['cloud_name']) && ! empty($config['api_key']) && ! empty($config['api_secret']));
    }

    private function cloudinary(): Cloudinary
    {
        $config = config('services.cloudinary', []);

        if (! empty($config['url'])) {
            return new Cloudinary($config['url']);
        }

        return new Cloudinary([
            'cloud' => [
                'cloud_name' => $config['cloud_name'] ?? null,
                'api_key' => $config['api_key'] ?? null,
                'api_secret' => $config['api_secret'] ?? null,
            ],
            'url' => ['secure' => true],
        ]);
    }

    private function cloudinaryPublicId(string $url): ?string
    {
        if (! preg_match('#/upload/(?:v\d+/)?(.+)$#', parse_url($url, PHP_URL_PATH) ?? '', $matches)) {
            return null;
        }

        return preg_replace('/\.[A-Za-z0-9]+$/', '', $matches[1]);
    }
}
