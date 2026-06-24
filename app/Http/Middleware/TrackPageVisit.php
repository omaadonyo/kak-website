<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TrackPageVisit
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->isMethod('GET') && !$request->ajax() && !$request->expectsJson()) {
            $path = $request->path();
            $skip = ['_debugbar', 'livewire', 'telescope', '_ignition', 'admin', 'preview'];

            foreach ($skip as $prefix) {
                if (str_starts_with($path, $prefix)) return $response;
            }

            $ip = $request->ip();
            $country = null;
            $city = null;

            if ($ip && $ip !== '127.0.0.1' && $ip !== '::1') {
                try {
                    $geo = Http::timeout(2)->get("http://ip-api.com/json/{$ip}?fields=country,city");
                    if ($geo->successful()) {
                        $country = $geo['country'];
                        $city = $geo['city'];
                    }
                } catch (\Exception $e) {}
            }

            PageVisit::create([
                'page' => $path ?: '/',
                'ip_address' => $ip,
                'user_agent' => $request->userAgent(),
                'country' => $country,
                'city' => $city,
                'referrer' => $request->header('referer'),
                'visited_at' => now(),
            ]);
        }

        return $response;
    }
}
