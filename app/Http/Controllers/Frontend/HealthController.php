<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $database = 'ok';

        try {
            DB::connection()->getPdo();
        } catch (Throwable) {
            $database = 'unavailable';
        }

        $ready = $database === 'ok';

        return response()->json([
            'data' => [
                'service' => 'dcl-website',
                'status' => $ready ? 'ok' : 'degraded',
                'database' => $database,
            ],
        ], $ready ? 200 : 503);
    }
}
