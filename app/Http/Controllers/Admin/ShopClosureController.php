<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ShopClosure;
use Illuminate\Http\Request;

class ShopClosureController extends Controller
{
    public function index(ShopClosure $shopClosure)
    {
        return view('admin.shop-closure.index', [
            'isClosed' => $shopClosure->isClosed(),
        ]);
    }

    public function update(Request $request, ShopClosure $shopClosure)
    {
        $validated = $request->validate([
            'closed' => ['required', 'boolean'],
        ]);

        $closed = (bool) $validated['closed'];
        $shopClosure->setClosed($closed);

        return redirect()->route('admin.shop-closure.index')->with(
            'success',
            $closed ? 'Mode toko libur sudah aktif.' : 'Toko kembali menerima pesanan.'
        );
    }
}
