<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudioDesignStorageService
{
    /**
     * Validasi dimensi gambar & MIME nyata, lalu simpan file resolusi asli ke user-designs/raw/.
     */
    public function storeRawCustomerImage(
        UploadedFile $file,
        int $minWidth = 300,
        int $minHeight = 300
    ): array {
        $imageInfo = @getimagesize($file->getRealPath());
        if (! $imageInfo) {
            throw ValidationException::withMessages([
                'uploaded_image' => 'File gambar tidak valid atau rusak.',
            ]);
        }

        [$width, $height] = $imageInfo;
        if ($width < $minWidth || $height < $minHeight) {
            throw ValidationException::withMessages([
                'uploaded_image' => "Resolusi gambar ({$width}x{$height}px) di bawah standar cetak minimum ({$minWidth}x{$minHeight}px).",
            ]);
        }

        $path = $file->store('user-designs/raw', 'public');

        return [
            'path' => $path,
            'url' => '/storage/' . $path,
            'width' => $width,
            'height' => $height,
            'original_name' => $file->getClientOriginalName(),
        ];
    }

    /**
     * Simpan hasil render canvas gabungan ke user-designs/previews/.
     */
    public function storePreviewDataUrl(string $dataUrl): ?string
    {
        if (! preg_match('/^data:image\/(png|jpeg|webp);base64,(.+)$/', $dataUrl, $matches)) {
            return null;
        }

        $binary = base64_decode($matches[2], true);
        if ($binary === false || strlen($binary) > 5 * 1024 * 1024) {
            return null;
        }

        $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $path = 'user-designs/previews/' . Str::uuid() . '.' . $ext;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    /**
     * Simpan clipart/template admin ke studio-assets/ dengan sanitasi SVG agar bebas XSS.
     */
    public function storeAdminStudioAsset(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $mime = $file->getMimeType();

        if ($ext === 'svg' || str_contains((string) $mime, 'svg')) {
            $raw = file_get_contents($file->getRealPath()) ?: '';
            $clean = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $raw);
            $clean = preg_replace('/\son\w+\s*=\s*(["\']).*?\1/i', '', (string) $clean);
            $path = 'studio-assets/' . Str::uuid() . '.svg';
            Storage::disk('public')->put($path, (string) $clean);

            return ['path' => $path, 'mime' => 'image/svg+xml'];
        }

        $path = $file->store('studio-assets', 'public');
        return ['path' => $path, 'mime' => $mime];
    }
}
