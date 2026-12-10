<?php

namespace App\Http\Controllers;

use App\Models\Package;

class CartController extends Controller
{
    public function index()
    {
        $cartIds = session()->get('cart', []);

        $packages = Package::whereIn('id', $cartIds)
            ->where('is_active', 1)
            ->get();

        $total = $packages->sum('price');

        return view('cart.index', compact('packages', 'total'));
    }

    public function add($slug)
    {
        $package = Package::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        $cart = session()->get('cart', []);

        if (!in_array($package->id, $cart)) {
            $cart[] = $package->id;

            session()->put('cart', $cart);

            return redirect()
                ->route('cart.index')
                ->with('success', 'Paket berhasil ditambahkan ke keranjang!');
        }

        return redirect()
            ->route('cart.index')
            ->with('info', 'Paket ini sudah ada di keranjang.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        $cart = array_values(array_filter(
            $cart,
            fn ($packageId) => (int) $packageId !== (int) $id
        ));

        session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Paket berhasil dihapus dari keranjang.');
    }
}