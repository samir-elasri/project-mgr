<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RequestAudit
{
    public function handle(Request $request, Closure $next)
    {
        $userId = optional($request->user())->id;
        Log::info('API AUDIT', [
            'user_id' => $userId,
            'endpoint' => $request->method().' '.$request->path(),
            'timestamp' => now()->toDateTimeString(),
        ]);
        return $next($request);
    }
}
