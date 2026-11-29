<?php

namespace App\Console\Commands;

use App\Models\Banner;
use App\Services\BannerImage;
use Illuminate\Console\Command;

/** php artisan banners:optimize - shrinks the banners already uploaded (the old big files are kept). */
class BannersOptimize extends Command
{
    protected $signature = 'banners:optimize';

    protected $description = 'Make the existing banner pictures small and fast (WebP, max 1600 px wide)';

    public function handle(): int
    {
        foreach (Banner::all() as $b) {
            $old = public_path((string) $b->uploads);
            if (!$b->uploads || !is_file($old)) {
                $this->warn("#{$b->id} missing file: {$b->uploads}");
                continue;
            }
            $before = filesize($old);
            $new = BannerImage::optimize($b->uploads, false);
            if ($new === $b->uploads) {
                $this->line("#{$b->id} {$b->uploads}: already small or not a PNG/JPG (" . round($before / 1024) . ' KB)');
                continue;
            }
            $b->uploads = $new;
            $b->save();
            $this->info("#{$b->id} " . round($before / 1024) . ' KB -> ' . round(filesize(public_path($new)) / 1024) . " KB  ({$new})");
        }

        return self::SUCCESS;
    }
}
