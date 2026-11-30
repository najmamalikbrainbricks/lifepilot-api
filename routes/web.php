<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (request()->wantsJson()) {
        return response()->json([
            'status' => 'online',
            'app' => 'LifePilot API',
            'version' => 'v1.0',
            'database' => 'Connected (TiDB Cloud)',
            'endpoints' => [
                'login' => url('/api/v1/auth/login'),
                'register' => url('/api/v1/auth/register'),
            ],
        ]);
    }

    // Redirect to web frontend login / dashboard if configured
    $frontendUrl = env('FRONTEND_URL');
    if ($frontendUrl && $frontendUrl !== 'http://localhost:3000') {
        return redirect($frontendUrl);
    }

    return response()->json([
        'status' => 'online',
        'app' => 'LifePilot API',
        'version' => 'v1.0',
        'database' => 'Connected (TiDB Cloud)',
        'message' => 'LifePilot Backend API is running successfully.',
        'endpoints' => [
            'login' => url('/api/v1/auth/login'),
            'register' => url('/api/v1/auth/register'),
        ],
    ]);
});
