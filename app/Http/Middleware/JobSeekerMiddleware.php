<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JobSeekerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user()->type === 'applicant') {
            return $next($request);
        }

        return redirect()->route('dashboard')->with('error', 'Access denied. Job seeker access only.');
    }
}
