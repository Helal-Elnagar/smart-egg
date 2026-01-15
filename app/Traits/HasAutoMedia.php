<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Spatie\MediaLibrary\InteractsWithMedia;

trait HasAutoMedia
{
    use InteractsWithMedia;

    public static function bootHasAutoMedia(): void
    {
        static::saved(function ($model) {
            if (method_exists($model, 'autoUploadMediaFromRequest')) {
                $model->autoUploadMediaFromRequest();
            }
        });
    }

    // If your model overrides registerMediaCollections(), call $this->registerAutoMediaCollections() inside it.
    public function registerMediaCollections(): void
    {
        $this->registerAutoMediaCollections();

        if (method_exists($this, 'extraRegisterMediaCollections')) {
            $this->extraRegisterMediaCollections();
        }
    }

    public function registerAutoMediaCollections(): void
    {
        foreach ($this->normalizeMediaMap($this->getAutoMediaMap()) as $cfg) {
            $mc = $this->addMediaCollection($cfg['collection']);
            if (! $cfg['multiple']) {
                $mc->singleFile();
            }
        }
    }

    public function autoUploadMediaFromRequest(): void
    {
        $request = request();
        if (! $request || ! $request->method()) {
            return;
        }

        foreach ($this->normalizeMediaMap($this->getAutoMediaMap()) as $cfg) {
            $field = $cfg['field'];
            $collection = $cfg['collection'];
            $multiple = $cfg['multiple'];
            $clearOnUpdate = $cfg['clear_on_update'];
            $preserveOriginal = $cfg['preserve_original'];

            if ($multiple) {
                $files = $request->file($field);
                if (is_array($files) && count($files)) {
                    if ($clearOnUpdate) {
                        $this->clearMediaCollection($collection);
                    }
                    foreach ($files as $file) {
                        if ($file instanceof UploadedFile) {
                            [$compressedPath, $compressedExt] = $this->compressUpload($file);
                            try {
                                $originalName = method_exists($file, 'getClientOriginalName') ? (string) $file->getClientOriginalName() : null;
                                $sanitized = $this->sanitizeOriginalFileName($originalName, $compressedExt);
                                $hashed = $this->encodedFileNameFromPath($compressedPath, $compressedExt);
                                $adder = $this->addMedia($compressedPath)
                                    ->usingFileName($sanitized)
                                    ->withCustomProperties([
                                        'original_name' => $originalName,
                                        'sha256' => @hash_file('sha256', $compressedPath) ?: null,
                                        'hashed_name' => $hashed,
                                    ]);
                                if ($preserveOriginal) {
                                    $adder->preservingOriginal();
                                }
                                $adder->toMediaCollection($collection);
                            } finally {
                                $this->cleanupTemporary($compressedPath);
                            }
                        }
                    }
                }
            } else {
                if ($request->hasFile($field)) {
                    if ($clearOnUpdate) {
                        $this->clearMediaCollection($collection);
                    }
                    $file = $request->file($field);
                    [$compressedPath, $compressedExt] = $this->compressUpload($file);
                    try {
                        $originalName = method_exists($file, 'getClientOriginalName') ? (string) $file->getClientOriginalName() : null;
                        $sanitized = $this->sanitizeOriginalFileName($originalName, $compressedExt);
                        $hashed = $this->encodedFileNameFromPath($compressedPath, $compressedExt);
                        $adder = $this->addMedia($compressedPath)
                            ->usingFileName($sanitized)
                            ->withCustomProperties([
                                'original_name' => $originalName,
                                'sha256' => @hash_file('sha256', $compressedPath) ?: null,
                                'hashed_name' => $hashed,
                            ]);
                        if ($preserveOriginal) {
                            $adder->preservingOriginal();
                        }
                        $adder->toMediaCollection($collection);
                    } finally {
                        $this->cleanupTemporary($compressedPath);
                    }
                } elseif ($request->boolean("{$field}_remove")) {
                    $this->clearMediaCollection($collection);
                }
            }
        }
    }

    protected function getAutoMediaMap(): array
    {
        // Prefer a model method if provided
        if (method_exists($this, 'autoMedia')) {
            return (array) $this->autoMedia();
        }

        // Or a property defined on the model
        return property_exists($this, 'autoMedia') ? (array) $this->autoMedia : [];
    }

    protected function normalizeMediaMap(array $map): array
    {
        $normalized = [];

        foreach ($map as $key => $value) {
            if (is_int($key)) {
                $field = (string) $value;
                $normalized[] = [
                    'field' => $field,
                    'collection' => $field,
                    'multiple' => false,
                    'clear_on_update' => true,
                    'preserve_original' => false,
                ];

                continue;
            }

            $field = (string) $key;

            if (is_string($value)) {
                $normalized[] = [
                    'field' => $field,
                    'collection' => $value,
                    'multiple' => false,
                    'clear_on_update' => true,
                    'preserve_original' => false,
                ];

                continue;
            }

            if (is_array($value)) {
                $normalized[] = [
                    'field' => $field,
                    'collection' => (string) ($value['collection'] ?? $field),
                    'multiple' => (bool) ($value['multiple'] ?? false),
                    'clear_on_update' => (bool) ($value['clear_on_update'] ?? ! ($value['multiple'] ?? false)),
                    'preserve_original' => (bool) ($value['preserve_original'] ?? false),
                ];
            }
        }

        return $normalized;
    }

    protected function encodedFileName(UploadedFile $file): string
    {
        return $this->encodedFileNameFromPath($file->getPathname(), ($file->getClientOriginalExtension() ?: $file->extension()) ?: 'bin');
    }

    protected function encodedFileNameFromPath(string $path, string $extension): string
    {
        $full = @hash_file('sha256', $path) ?: bin2hex(random_bytes(32));
        $hash = substr($full, 0, 16);
        $suffix = substr(bin2hex(random_bytes(8)), 0, 8);
        $ext = strtolower(preg_replace('/[^a-z0-9]+/i', '', (string) $extension)) ?: 'bin';

        return $hash.'-'.$suffix.'.'.$ext;
    }

    protected function sanitizeOriginalFileName(?string $original, string $extension): string
    {
        $ext = strtolower(preg_replace('/[^a-z0-9]+/i', '', (string) $extension)) ?: 'bin';
        $base = trim((string) ($original ?? ''));
        if ($base === '') {
            return 'file-'.substr(bin2hex(random_bytes(8)), 0, 8).'.'.$ext;
        }
        // Remove path parts and normalize whitespace
        $base = preg_replace('/\\\\|\//', '', $base);
        // Separate provided extension and replace with compressed extension
        $nameOnly = pathinfo($base, PATHINFO_FILENAME);
        // Allow common characters, collapse spaces
        $nameOnly = preg_replace('/[^\p{L}\p{N}_\-\. ]/u', '', $nameOnly) ?? 'file';
        $nameOnly = trim(preg_replace('/\s+/', ' ', $nameOnly));
        if ($nameOnly === '') {
            $nameOnly = 'file';
        }

        return $nameOnly.'.'.$ext;
    }

    protected function compressUpload(UploadedFile $file): array
    {
        $mime = strtolower((string) $file->getMimeType());
        $tmpDir = storage_path('app/media-tmp');
        if (! is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }

        // JPEG
        if (str_contains($mime, 'image/jpeg') || str_contains($mime, 'image/jpg')) {
            $image = @imagecreatefromjpeg($file->getPathname());
            if ($image) {
                $out = $tmpDir.'/'.bin2hex(random_bytes(16)).'.jpg';
                // Quality 85
                @imagejpeg($image, $out, 85);
                @imagedestroy($image);

                return [$out, 'jpg'];
            }
        }

        // PNG
        if (str_contains($mime, 'image/png')) {
            $image = @imagecreatefrompng($file->getPathname());
            if ($image) {
                $out = $tmpDir.'/'.bin2hex(random_bytes(16)).'.png';
                // Compression level 6 (0-9)
                @imagepng($image, $out, 6);
                @imagedestroy($image);

                return [$out, 'png'];
            }
        }

        // GIF (minimal compression)
        if (str_contains($mime, 'image/gif')) {
            $image = @imagecreatefromgif($file->getPathname());
            if ($image) {
                $out = $tmpDir.'/'.bin2hex(random_bytes(16)).'.gif';
                @imagegif($image, $out);
                @imagedestroy($image);

                return [$out, 'gif'];
            }
        }

        // Non-image or failed: return original path
        $ext = ($file->getClientOriginalExtension() ?: $file->extension()) ?: 'bin';

        return [$file->getPathname(), $ext];
    }

    protected function cleanupTemporary(string $path): void
    {
        $tmpDir = storage_path('app/media-tmp');
        if ($path && str_starts_with($path, $tmpDir) && file_exists($path)) {
            @unlink($path);
        }
    }
}
