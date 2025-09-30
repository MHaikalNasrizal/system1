<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequireFaceRegistration
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && !$user->azure_person_id) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Face registration required.',
                    'redirect' => route('face.register.show')
                ], 403);
            }

            return redirect()->route('face.register.show')
                ->with('warning', 'Please register your face to access this feature.');
        }

        return $next($request);
    }
}