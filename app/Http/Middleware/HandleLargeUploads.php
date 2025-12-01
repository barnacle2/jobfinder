<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleLargeUploads
{
    public function handle(Request $request, Closure $next): Response
    {
        $contentLength = $request->header('Content-Length');
        $postMaxSize = $this->parseSize(ini_get('post_max_size'));
        
        if ($contentLength > $postMaxSize) {
            return response()->json([
                'message' => 'The upload size exceeds the maximum allowed size of ' . ini_get('post_max_size')
            ], 413);
        }

        return $next($request);
    }

    private function parseSize($size)
    {
        $unit = preg_replace('/[^bkmgtpezy]/i', '', $size);
        $size = preg_replace('/[^0-9\.]/', '', $size);
        
        return round($size * pow(1024, stripos('bkmgtpezy', $unit[0])));
    }
}
