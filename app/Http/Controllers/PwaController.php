<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

/**
 * "Add to Home Screen" (PWA) follows the logo uploaded in Admin > Site Settings:
 *  - /app-manifest.json  lists icons that are built from that logo
 *  - /pwa-icon/{size}.png draws the logo centred on a white square (JPG / PNG logos; an SVG logo or a missing GD falls back to the built-in icons)
 * With no uploaded logo everything falls back to the built-in icon files.
 */
class PwaController extends Controller
{
    private const SIZES = [180, 192, 512];

    private function customLogoFile(): ?string
    {
        $path = SiteSetting::get('logo');
        if (!$path) {
            return null;
        }
        $file = public_path($path);

        return is_file($file) ? $file : null;
    }

    private function version(): string
    {
        $f = $this->customLogoFile();

        return $f ? (string) filemtime($f) : '0';
    }

    public function manifest()
    {
        $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true) ?: [];
        if ($this->customLogoFile()) {
            $v = $this->version();
            $manifest['icons'] = [
                ['src' => url('/pwa-icon/192.png?v=' . $v), 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => url('/pwa-icon/512.png?v=' . $v), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => url('/pwa-icon/512.png?v=' . $v . '&maskable=1'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ];
            foreach (($manifest['shortcuts'] ?? []) as $i => $sc) {
                $manifest['shortcuts'][$i]['icons'] = [['src' => url('/pwa-icon/192.png?v=' . $v), 'sizes' => '192x192']];
            }
        }

        return response()->json($manifest)->header('Content-Type', 'application/manifest+json')->header('Cache-Control', 'public, max-age=300');
    }

    public function icon(Request $request, int $size)
    {
        $size = in_array($size, self::SIZES, true) ? $size : 192;
        $static = $size === 180 ? 'images/pwa/apple-touch-icon.png' : ($size === 512 ? 'images/pwa/icon-512.png' : 'images/pwa/icon-192.png');
        $file = $this->customLogoFile();
        $ext = $file ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : '';

        if (!$file || !function_exists('imagecreatetruecolor') || !in_array($ext, ['png', 'jpg', 'jpeg', 'gif'], true)) {
            return redirect(asset($static));
        }
        $src = @($ext === 'png' ? imagecreatefrompng($file) : ($ext === 'gif' ? imagecreatefromgif($file) : imagecreatefromjpeg($file)));
        if (!$src) {
            return redirect(asset($static));
        }

        $out = imagecreatetruecolor($size, $size);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        // maskable icons need a wider safe margin (the phone crops them into a circle / squircle)
        $box = (int) round($size * ($request->boolean('maskable') ? 0.58 : 0.82));
        $w = imagesx($src);
        $h = imagesy($src);
        $scale = min($box / $w, $box / $h);
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));
        imagecopyresampled($out, $src, (int) (($size - $nw) / 2), (int) (($size - $nh) / 2), 0, 0, $nw, $nh, $w, $h);

        ob_start();
        imagepng($out, null, 6);
        $png = ob_get_clean();
        imagedestroy($src);
        imagedestroy($out);

        return response($png, 200, ['Content-Type' => 'image/png', 'Cache-Control' => 'public, max-age=86400']);
    }
}
