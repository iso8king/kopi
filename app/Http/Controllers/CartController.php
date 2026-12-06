<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Keranjang disimpan di session dengan format [menu_id => qty]
    public function index()
    {
        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->where('is_available', true)->get();
        $total = $menus->sum(fn ($m) => $m->price * $cart[$m->id]);

        return view('orders.cart', compact('cart', 'menus', 'total'));
    }

    public function add(Menu $menu)
    {
        abort_unless($menu->is_available, 404);

        $cart = session('cart', []);
        $cart[$menu->id] = min(($cart[$menu->id] ?? 0) + 1, 50);
        session(['cart' => $cart]);

        return back()->with('success', $menu->name.' masuk keranjang.');
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate(['qty' => 'required|integer|min:1|max:50']);
        $cart = session('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id] = (int) $data['qty'];
            session(['cart' => $cart]);
        }

        return back();
    }

    public function remove(Menu $menu)
    {
        session()->forget('cart.'.$menu->id);

        return back();
    }
}
