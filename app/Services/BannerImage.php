<?php

namespace App\Services;

/**
 * Banner pictures are shown full width, so a 2 MB PNG makes the next slide wait for its download.
 * This shrinks a banner (max 1600 px wide) and saves it as WebP (JPEG if WebP is not available): usually 80-95% smaller, same look.
 * GIF / SVG / video files are left exactly as uploaded.
 */
class BannerImage
{
    public const MAX_WIDTH = 1600;

    /**
     * @param  string  $relative  path relative to /public, e.g. uploads/banners/1700000000_abc.png
     * @param  bool    $deleteOriginal  remove the big file after the small one is written
     * @return string  the path to use from now on (the same path when nothing could be done)
     */
    public static function optimize(string $relative, bool $deleteOriginal = true): string
    {
        $file = public_path($relative);
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!is_file($file) || !in_array($ext, ['png', 'jpg', 'jpeg'], true) || !function_exists('imagecreatetruecolor')) {
            return $relative;
        }

        $src = @($ext === 'png' ? imagecreatefrompng($file) : imagecreatefromjpeg($file));
        if (!$src) {
            return $relative;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $nw = min($w, self::MAX_WIDTH);
        $nh = (int) round($h * $nw / $w);
        $out = imagecreatetruecolor($nw, $nh);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 255, 255, 255, 127));
        imagecopyresampled($out, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $useWebp = function_exists('imagewebp');
        $dir = 'uploads/banners';
        if (!is_dir(public_path($dir))) {
            @mkdir(public_path($dir), 0755, true);
        }
        $name = pathinfo($file, PATHINFO_FILENAME) . ($useWebp ? '.webp' : '.jpg');
        $newRelative = $dir . '/' . $name;
        $target = public_path($newRelative);

        if (!$useWebp) {   // JPEG has no transparency: flatten on white
            $flat = imagecreatetruecolor($nw, $nh);
            imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
            imagecopy($flat, $out, 0, 0, 0, 0, $nw, $nh);
            imagedestroy($out);
            $out = $flat;
        }
        $ok = $useWebp ? imagewebp($out, $target, 82) : imagejpeg($out, $target, 84);
        imagedestroy($src);
        imagedestroy($out);

        // only use it when it really is smaller
        if (!$ok || !is_file($target) || filesize($target) >= filesize($file)) {
            @unlink($target);

            return $relative;
        }
        @chmod($target, 0644);
        if ($deleteOriginal && $newRelative !== $relative) {
            @unlink($file);
        }

        return $newRelative;
    }
}
