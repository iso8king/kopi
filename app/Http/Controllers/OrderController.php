<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items')->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function checkout(Request $request)
    {
        $data = $request->validate(['table_number' => 'required|string|max:20']);
        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->where('is_available', true)->get();

        if ($menus->isEmpty()) {
            return redirect()->route('home')->withErrors('Keranjang masih kosong.');
        }

        // Harga selalu diambil dari database, bukan dari form
        DB::transaction(function () use ($request, $data, $cart, $menus) {
            $order = $request->user()->orders()->create([
                'table_number' => $data['table_number'],
                'total' => $menus->sum(fn ($m) => $m->price * $cart[$m->id]),
            ]);

            foreach ($menus as $menu) {
                $order->items()->create([
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'price' => $menu->price,
                    'qty' => $cart[$menu->id],
                ]);
            }
        });

        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Pesanan dibuat. Silakan bayar di kasir.');
    }
}
