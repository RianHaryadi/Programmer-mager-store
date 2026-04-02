<?php

namespace App\Http\Controllers;

use App\Services\DownloadService;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function __construct(private DownloadService $downloadService)
    {
    }

    public function download($token)
    {
        $download = $this->downloadService->resolveDownload($token);

        if (!$download)
            abort(404, 'Link download tidak ditemukan atau tidak valid.');

        // Ensure user is authorized
        if ($download->user_id !== auth()->id())
            abort(403, 'Anda tidak berhak mengunduh file ini.');

        $filePath = $this->downloadService->processDownload($download);

        $path = \Illuminate\Support\Facades\Storage::disk('local')->path($filePath);

        if (!file_exists($path)) {
            // Try in public if not found in local (compatibility)
            $path = \Illuminate\Support\Facades\Storage::disk('public')->path($filePath);
            if (!file_exists($path)) {
                abort(404, 'File asli tidak ditemukan di server.');
            }
        }

        return response()->download($path, $download->productFile->name);
    }
}
