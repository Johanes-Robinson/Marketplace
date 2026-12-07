<?php

namespace App\Support;

class Media
{
    /**
     * Ubah path file dari disk public menjadi URL yang selalu dapat diakses.
     */
    public static function url(?string $path, ?string $fallback = null): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return (string) $fallback;
        }

        if (str_starts_with($path, 'data:image/')) {
            return $path;
        }

        // Dukung data lama yang menyimpan URL lengkap ke folder /storage.
        if (preg_match('#^https?://[^/]+/storage/(.+)$#i', $path, $matches)) {
            $path = $matches[1];
        } elseif (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $diskPath = self::diskPath($path);

        if ($diskPath === '') {
            return (string) $fallback;
        }

        return route('media.show', ['path' => $diskPath], false);
    }

    /**
     * Samakan format path lama (storage/...) dan path baru untuk disk public.
     */
    public static function diskPath(?string $path): string
    {
        $path = str_replace('\\', '/', trim((string) $path));
        $path = preg_replace('#^/?storage/#i', '', $path) ?? $path;

        return ltrim($path, '/');
    }
}
