<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berkas;
use Illuminate\Support\Facades\Storage;

class BerkasController extends Controller
{
    /**
     * Show / download a berkas by id.
     */
    public function show($id)
    {
        $berkas = Berkas::find($id);

        if (! $berkas) {
            abort(404);
        }

        // if file path stored without disk prefix, use default disk
        $path = $berkas->file;

        $disksToTry = ['public', config('filesystems.default')];

        foreach ($disksToTry as $disk) {
            if (! $disk) continue;

            try {
                if (Storage::disk($disk)->exists($path)) {
                    $stream = Storage::disk($disk)->readStream($path);

                    if ($stream === false) {
                        continue;
                    }

                    $name = basename($path);
                    return response()->streamDownload(function () use ($stream) {
                        fpassthru($stream);
                        if (is_resource($stream)) fclose($stream);
                    }, $name, [
                        'Content-Type' => 'application/octet-stream'
                    ]);
                }
            } catch (\Throwable $e) {
                // try next disk
                continue;
            }
        }

        abort(404);
    }
}