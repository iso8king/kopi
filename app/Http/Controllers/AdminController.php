<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'todayCount' => Order::whereDate('created_at', today())->count(),
            'todayIncome' => Order::whereDate('created_at', today())->where('status', 'selesai')->sum('total'),
            'orders' => Order::with('user', 'items')->latest()->paginate(10),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(Order::STATUSES)]]);
        $order->update($data);

        return back()->with('success', 'Status pesanan #'.$order->id.' diperbarui.');
    }

    public function categories()
    {
        return view('admin.categories', ['categories' => Category::withCount('menus')->get()]);
    }

    public function storeCategory(Request $request)
    {
        Category::create($request->validate(['name' => 'required|string|max:50|unique:categories']));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->menus()->exists()) {
            return back()->withErrors('Kategori masih punya menu.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
