<?php

namespace App\Http\Middleware;

use App\Services\ShopClosure;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureShopIsOpen
{
    public function __construct(private ShopClosure $shopClosure)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        return $this->shopClosure->withSharedStatus(function (bool $closed) use ($request, $next) {
            if (!$closed) {
                return $next($request);
            }

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Benny Loves Coffee sedang libur. Checkout sementara tidak tersedia.',
                ], 503);
            }

            return response()->view('shop.closed', [], 503);
        });
    }
}
