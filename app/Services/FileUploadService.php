<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    public function uploadImage(UploadedFile $file, string $directory): string
    {
        $extension = $file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'png';
        $filename = Str::uuid()->toString().'.'.strtolower($extension);

        return $file->storeAs($directory, $filename, 'public');
    }

    public function uploadPdf(UploadedFile $file, string $directory): array
    {
        $filename = Str::uuid()->toString().'.pdf';
        $path = $file->storeAs($directory, $filename, 'public');

        return [
            'path' => $path,
            'original_name' => $this->sanitizeFilename($file->getClientOriginalName()),
        ];
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    protected function sanitizeFilename(string $filename): string
    {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $ext = pathinfo($filename, PATHINFO_EXTENSION) ?: 'pdf';
        $clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base) ?: 'resume';

        return substr($clean, 0, 80).'.'.strtolower($ext);
    }
}
