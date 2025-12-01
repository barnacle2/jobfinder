<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CompanyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (!Auth::check()) {
                Log::error('CompanyMiddleware: User not authenticated');
                return redirect()->route('login');
            }

            $user = Auth::user();
            if (!$user) {
                Log::error('CompanyMiddleware: User object is null');
                return redirect()->route('login');
            }

            Log::info('CompanyMiddleware: User check', [
                'id' => $user->id,
                'email' => $user->email,
                'type' => $user->type ?? 'no type'
            ]);

            if ($user->type !== 'company') {
                Log::error('CompanyMiddleware: Invalid user type', [
                    'expected' => 'company',
                    'actual' => $user->type ?? 'no type'
                ]);
                return redirect()->route('dashboard')->with('error', 'Access denied. Company access only.');
            }

            return $next($request);
        } catch (\Exception $e) {
            Log::error('CompanyMiddleware: Exception occurred', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('dashboard')->with('error', 'An error occurred. Please try again.');
        }
    }
}
