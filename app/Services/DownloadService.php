<?php

namespace App\Services;

use App\Models\Download;
use App\Models\Order;
use App\Models\ProductFile;
use Illuminate\Support\Str;

class DownloadService
{
    public function generateTokensForOrder(Order $order): void
    {
        foreach ($order->items as $item) {
            if (!$item->product)
                continue;

            foreach ($item->product->files as $file) {
                // Avoid duplicates
                $exists = Download::where('user_id', $order->user_id)
                    ->where('product_file_id', $file->id)
                    ->where('order_id', $order->id)
                    ->exists();

                if (!$exists) {
                    Download::create([
                        'user_id' => $order->user_id,
                        'product_file_id' => $file->id,
                        'order_id' => $order->id,
                        'token' => Str::random(64),
                        'expires_at' => now()->addHours(48),
                        'download_count' => 0,
                        'max_downloads' => $item->product->download_limit ?? 3,
                    ]);
                }
            }
        }
    }

    public function resolveDownload(string $token): ?Download
    {
        return Download::where('token', $token)
            ->with(['productFile', 'user'])
            ->first();
    }

    public function processDownload(Download $download): string
    {
        if ($download->isExpired()) {
            abort(410, 'Link download sudah kedaluwarsa. Silakan hubungi admin.');
        }

        if ($download->isLimitReached()) {
            abort(403, 'Batas download sudah tercapai (' . $download->max_downloads . 'x).');
        }

        $download->increment('download_count');
        $download->update(['last_downloaded_at' => now()]);

        return $download->productFile->file_path;
    }
}
