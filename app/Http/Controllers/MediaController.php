<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Bazada saqlangan media fayllarni ochiq URL orqali beradi (/media/...).
 */
class MediaController extends Controller
{
    public function show(Request $request, string $path)
    {
        $path = trim(str_replace('\\', '/', $path), '/');

        if ($path === '') {
            abort(404);
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            abort(404);
        }

        $etag = '"'.md5($path.'|'.(int) $disk->lastModified($path)).'"';

        if (trim((string) $request->header('If-None-Match')) === $etag) {
            return response('', 304, ['ETag' => $etag]);
        }

        $contents = (string) $disk->get($path);

        return response($contents, 200, [
            'Content-Type' => (string) ($disk->mimeType($path) ?: 'application/octet-stream'),
            'Content-Length' => (string) strlen($contents),
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'ETag' => $etag,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
