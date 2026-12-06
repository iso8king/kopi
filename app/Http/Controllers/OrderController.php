<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items')->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== 'menunggu') {
            return back()->withErrors('Pesanan sudah diproses, tidak bisa dibatalkan.');
        }

        $order->update(['status' => 'batal']);

        return back()->with('success', 'Pesanan #'.$order->id.' dibatalkan.');
    }

    public function receipt(Request $request, Order $order)
    {
        abort_unless($request->user()->isAdmin() || $order->user_id === $request->user()->id, 403);

        return view('orders.receipt', ['order' => $order->load('items', 'user')]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'table_number' => 'required|string|max:20',
            'note' => 'nullable|string|max:255',
        ]);
        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->where('is_available', true)->get();

        if ($menus->isEmpty()) {
            return redirect()->route('home')->withErrors('Keranjang masih kosong.');
        }

        // Harga selalu diambil dari database, bukan dari form
        DB::transaction(function () use ($request, $data, $cart, $menus) {
            $order = $request->user()->orders()->create([
                'table_number' => $data['table_number'],
                'note' => $data['note'] ?? null,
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
