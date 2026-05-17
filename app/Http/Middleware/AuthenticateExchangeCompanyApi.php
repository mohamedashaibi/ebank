<?php

namespace App\Http\Middleware;

use App\Models\ExchangeCompanyApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateExchangeCompanyApi
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-API-Key')
            ?? $request->query('api_key')
            ?? $this->bearerToken($request);
        if (! $key) {
            return response()->json(['message' => 'API key required. Use X-API-Key header or Authorization: Bearer <token>'], 401);
        }
        $apiKey = ExchangeCompanyApiKey::where('key', $key)->first();
        if (! $apiKey) {
            return response()->json(['message' => 'Invalid API key'], 401);
        }
        $apiKey->update(['last_used_at' => now()]);
        $request->attributes->set('exchange_company', $apiKey->exchangeCompany);
        $request->setUserResolver(fn () => null);
        return $next($request);
    }

    private function bearerToken(Request $request): ?string
    {
        $header = $request->header('Authorization');
        if (! $header || ! str_starts_with($header, 'Bearer ')) {
            return null;
        }
        return substr($header, 7);
    }
}
