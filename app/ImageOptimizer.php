<?php
declare(strict_types=1);

/**
 * Automatic Server-Side Image Optimizer (Strictly <= 250 KB / 250,000 bytes).
 * Preserves transparent PNGs when appropriate and resizes/compresses JPEGs/WebPs cleanly.
 */
final class ImageOptimizer
{
    public const MAX_BYTES = 250000;

    /**
     * Optimize a PHP uploaded file into $destRelDir and return relative path & byte stats.
     *
     * @return array{ok:bool, error?:string, path?:string, bytes?:int, kb?:float}
     */
    public static function handleUpload(
        array $file,
        string $destRelDir,
        string $filenamePrefix = 'img',
        bool $preserveTransparency = false,
        int $initialMaxWidth = 1400
    ): array {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'No file uploaded.'];
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Upload failed with error code ' . (int)$file['error'] . '.'];
        }
        if (($file['size'] ?? 0) > 15 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Source image exceeds 15 MB limit before optimization.'];
        }

        $tmpPath = (string)($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmpPath) && !is_file($tmpPath)) {
            return ['ok' => false, 'error' => 'Invalid uploaded image stream.'];
        }

        return self::optimizeFile($tmpPath, $destRelDir, $filenamePrefix, $preserveTransparency, $initialMaxWidth);
    }

    /**
     * Optimize any local source image file into $destRelDir strictly <= 250 KB.
     *
     * @return array{ok:bool, error?:string, path?:string, bytes?:int, kb?:float}
     */
    public static function optimizeFile(
        string $srcPath,
        string $destRelDir,
        string $filenamePrefix = 'img',
        bool $preserveTransparency = false,
        int $initialMaxWidth = 1400
    ): array {
        if (!extension_loaded('gd')) {
            return ['ok' => false, 'error' => 'PHP GD extension is required for image optimization.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($srcPath);
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowed, true)) {
            return ['ok' => false, 'error' => 'Unsupported image type (' . $mime . '). Upload JPG, PNG, or WebP.'];
        }

        $im = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($srcPath),
            'image/png' => @imagecreatefrompng($srcPath),
            'image/webp' => @imagecreatefromwebp($srcPath),
            default => false,
        };
        if (!$im) {
            return ['ok' => false, 'error' => 'Could not decode image data.'];
        }

        // Respect EXIF rotation on camera JPEGs
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($srcPath);
            if (!empty($exif['Orientation'])) {
                switch ((int)$exif['Orientation']) {
                    case 3:
                        $rot = imagerotate($im, 180, 0);
                        if ($rot) { imagedestroy($im); $im = $rot; }
                        break;
                    case 6:
                        $rot = imagerotate($im, -90, 0);
                        if ($rot) { imagedestroy($im); $im = $rot; }
                        break;
                    case 8:
                        $rot = imagerotate($im, 90, 0);
                        if ($rot) { imagedestroy($im); $im = $rot; }
                        break;
                }
            }
        }

        $rootDir = dirname(__DIR__);
        $cleanRelDir = trim(str_replace('\\', '/', $destRelDir), '/');
        $absDir = $rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanRelDir);
        if (!is_dir($absDir) && !mkdir($absDir, 0755, true) && !is_dir($absDir)) {
            imagedestroy($im);
            return ['ok' => false, 'error' => 'Unable to create upload directory.'];
        }

        $origW = imagesx($im);
        $origH = imagesy($im);
        $keepPng = $preserveTransparency && $mime === 'image/png';
        $ext = $keepPng ? 'png' : 'jpg';
        $safePrefix = Security::slugify($filenamePrefix) ?: 'media';
        $filename = $safePrefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
        $absDest = $absDir . DIRECTORY_SEPARATOR . $filename;
        $relDest = $cleanRelDir . '/' . $filename;

        $curW = min($initialMaxWidth, $origW);
        $curH = max(1, (int)round($origH * ($curW / max(1, $origW))));

        $savedBytes = 0;
        $success = false;

        for ($pass = 0; $pass < 9; $pass++) {
            $canvas = imagecreatetruecolor($curW, $curH);
            if ($keepPng) {
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                $trans = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
                imagefill($canvas, 0, 0, $trans);
            } else {
                $white = imagecolorallocate($canvas, 255, 255, 255);
                imagefill($canvas, 0, 0, $white);
            }
            imagecopyresampled($canvas, $im, 0, 0, 0, 0, $curW, $curH, $origW, $origH);

            if ($keepPng) {
                if ($pass >= 1) {
                    imagetruecolortopalette($canvas, true, 256);
                }
                imagepng($canvas, $absDest, 9);
                clearstatcache(true, $absDest);
                $sz = is_file($absDest) ? (int)filesize($absDest) : PHP_INT_MAX;
                imagedestroy($canvas);
                if ($sz <= self::MAX_BYTES) {
                    $savedBytes = $sz;
                    $success = true;
                    break;
                }
            } else {
                foreach ([84, 76, 68, 60, 52, 44] as $q) {
                    imagejpeg($canvas, $absDest, $q);
                    clearstatcache(true, $absDest);
                    $sz = is_file($absDest) ? (int)filesize($absDest) : PHP_INT_MAX;
                    if ($sz <= self::MAX_BYTES) {
                        $savedBytes = $sz;
                        $success = true;
                        break 2;
                    }
                }
                imagedestroy($canvas);
            }

            $curW = max($keepPng ? 240 : 480, (int)round($curW * 0.82));
            $curH = max(120, (int)round($curH * 0.82));
        }

        imagedestroy($im);

        if (!$success) {
            clearstatcache(true, $absDest);
            $finalSz = is_file($absDest) ? (int)filesize($absDest) : 0;
            if ($finalSz > self::MAX_BYTES || $finalSz === 0) {
                @unlink($absDest);
                return ['ok' => false, 'error' => 'Could not compress image under 250 KB cleanly.'];
            }
            $savedBytes = $finalSz;
        }

        return [
            'ok' => true,
            'path' => $relDest,
            'bytes' => $savedBytes,
            'kb' => round($savedBytes / 1024, 1),
        ];
    }
}
