<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantBySlug
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $slug = $request->route('tenant_slug'); // capture slug from URL

        // 1️⃣ Validate slug exists
        if (!$slug) {
            // Slug missing
            return redirect('/login')->with('error', 'Tenant not specified.');
        }

        // 2️⃣ Try to fetch tenant safely
        $user = User::where('slug', $slug)->first(); // use first() instead of firstOrFail()

        if (!$user) {
            // Slug invalid
            return redirect('/login')->with('error', 'Invalid tenant.');
        }

        // 3️⃣ Bind tenant globally (for later use)
        app()->instance('tenant', $user);

        // Optional: store in session
        session([
            'tenant_id' => $user->id,
            'tenant_slug' => $user->slug,
        ]);

        return $next($request);
    }

}
