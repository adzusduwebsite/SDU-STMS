<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileStorageService
{
    public const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'png', 'jpg', 'jpeg'];

    public const MAX_BYTES = 10 * 1024 * 1024;

    /**
     * @return array{file_name: string, file_reference: string, file_size: int}
     */
    public function store(UploadedFile $file, string $folder = 'uploads'): array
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

    public function delete(?string $reference): void
    {
        if (! $reference) {
            return;
        }

        if (str_starts_with($reference, 'http://') || str_starts_with($reference, 'https://')) {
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
}
