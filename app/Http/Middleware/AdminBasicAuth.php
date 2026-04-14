<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminBasicAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = config('chatbot.admin.username', 'admin');
        $pass = config('chatbot.admin.password');

        if (! $pass) {
            abort(503, 'Admin password not configured.');
        }

        if ($request->getUser() !== $user || $request->getPassword() !== $pass) {
            return response('Unauthorized.', 401, [
                'WWW-Authenticate' => 'Basic realm="Admin Panel"',
            ]);
        }

        return $next($request);
    }
}
