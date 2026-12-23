<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $path = base_path('.release-id');

        if (! File::isFile($path)) {
            return response()->json(['status' => 'unavailable'], 503)
                ->header('Cache-Control', 'no-store, private');
        }

        $release = trim(File::get($path));

        if (! preg_match('/\A[0-9a-f]{40}\z/', $release)) {
            return response()->json(['status' => 'unavailable'], 503)
                ->header('Cache-Control', 'no-store, private');
        }

        return response()->json(['status' => 'ok', 'release' => $release])
            ->header('Cache-Control', 'no-store, private');
    }
}
