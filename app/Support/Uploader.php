<?php
declare(strict_types=1);

namespace App\Support;

use App\Models\Media;

/**
 * Validates and stores image uploads for the media library.
 *  - JPEG, PNG, WebP and GIF only, checked by content (finfo + getimagesize),
 *    never by the browser-supplied type or name.
 *  - Size limit from UPLOAD_MAX_MB, dimension limit 6000px.
 *  - Random file names under public/uploads/{folder}/{yyyy}/{mm}/.
 *  - A WebP copy (max 2400px wide) when the GD extension can make one.
 * SVG is refused on purpose: SVG files can carry scripts.
 */
final class Uploader
{
    public const MIME_EXT = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    /**
     * @param array $file one entry from $_FILES
     * @return array{ok:bool, id?:int, media?:array, error?:string}
     */
    public static function store(array $file, string $folder, string $alt = '', ?int $adminId = null): array
    {
        if (!isset(Media::FOLDERS[$folder])) {
            $folder = 'media';
        }
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => self::uploadError($error)];
        }
        $tmp = (string) ($file['tmp_name'] ?? '');
        if ($tmp === '' || (!is_uploaded_file($tmp) && PHP_SAPI !== 'cli')) {
            return ['ok' => false, 'error' => 'The upload did not arrive. Please try again.'];
        }
        return self::storeFromPath($tmp, (string) ($file['name'] ?? 'image'), $folder, $alt, $adminId, true);
    }

    /** Store a file already on disk (used by uploads and the CLI seeder). */
    public static function storeFromPath(string $source, string $originalName, string $folder, string $alt = '', ?int $adminId = null, bool $move = false): array
    {
        $maxBytes = (int) config('upload_max_mb', 5) * 1024 * 1024;
        $size = (int) @filesize($source);
        if ($size <= 0) {
            return ['ok' => false, 'error' => 'The file is empty.'];
        }
        if ($size > $maxBytes) {
            return ['ok' => false, 'error' => 'Images must be ' . config('upload_max_mb', 5) . ' MB or smaller.'];
        }

        $mime = (string) (new \finfo(FILEINFO_MIME_TYPE))->file($source);
        if (!isset(self::MIME_EXT[$mime])) {
            return ['ok' => false, 'error' => 'Use a JPG, PNG, WebP or GIF image.'];
        }
        $info = @getimagesize($source);
        if (!$info || ($info['mime'] ?? '') !== $mime) {
            return ['ok' => false, 'error' => 'That file is not a valid image.'];
        }
        [$width, $height] = $info;
        $maxPx = (int) config('upload_max_px', 6000);
        if ($width < 1 || $height < 1 || $width > $maxPx || $height > $maxPx) {
            return ['ok' => false, 'error' => "Images must be at most {$maxPx}px on each side."];
        }

        $sub = $folder . '/' . date('Y') . '/' . date('m');
        $dir = BASE_PATH . '/public/uploads/' . $sub;
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            return ['ok' => false, 'error' => 'The uploads folder is not writable.'];
        }
        $name = bin2hex(random_bytes(10));
        $ext = self::MIME_EXT[$mime];
        $target = "$dir/$name.$ext";

        $ok = $move && is_uploaded_file($source) ? move_uploaded_file($source, $target) : copy($source, $target);
        if (!$ok) {
            return ['ok' => false, 'error' => 'The image could not be saved.'];
        }
        @chmod($target, 0644);

        $webPath = "/uploads/$sub/$name.$ext";
        $webpPath = null;
        if ($mime !== 'image/webp' && self::makeWebp($target, $mime, "$dir/$name.webp")) {
            $webpPath = "/uploads/$sub/$name.webp";
        }

        $row = [
            'folder' => $folder, 'path' => $webPath, 'webp_path' => $webpPath,
            'original_name' => basename($originalName), 'mime_type' => $mime, 'size_bytes' => $size,
            'width' => $width, 'height' => $height, 'alt_text' => $alt, 'uploaded_by' => $adminId,
        ];
        $id = Media::create($row);
        return ['ok' => true, 'id' => $id, 'media' => Media::find($id)];
    }

    public static function webpSupported(): bool
    {
        return function_exists('imagewebp') && function_exists('imagecreatefromjpeg');
    }

    private static function makeWebp(string $source, string $mime, string $target): bool
    {
        if (!self::webpSupported() || $mime === 'image/gif') {
            return false;
        }
        try {
            $img = match ($mime) {
                'image/jpeg' => @imagecreatefromjpeg($source),
                'image/png'  => @imagecreatefrompng($source),
                default      => false,
            };
            if (!$img) {
                return false;
            }
            if (imagesx($img) > 2400) {
                $scaled = imagescale($img, 2400);
                $img = $scaled;
            }
            imagepalettetotruecolor($img);
            imagealphablending($img, true);
            imagesavealpha($img, true);
            $ok = imagewebp($img, $target, 82);
            return $ok && is_file($target);
        } catch (\Throwable $e) {
            error_log('WebP conversion failed: ' . $e->getMessage());
            return false;
        }
    }

    private static function uploadError(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'That image is larger than the server allows.',
            UPLOAD_ERR_PARTIAL => 'The upload was interrupted. Please try again.',
            UPLOAD_ERR_NO_FILE => 'Choose an image to upload.',
            default => 'The upload failed (code ' . $code . ').',
        };
    }
}
