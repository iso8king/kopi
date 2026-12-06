<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    // Daftar menu untuk pengunjung
    public function home(Request $request)
    {
        $menus = Menu::with('category')
            ->where('is_available', true)
            ->when($request->kategori, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->cari, fn ($q, $kata) => $q->where('name', 'like', '%'.$kata.'%'))
            ->orderBy('name')
            ->get();

        return view('menu.home', ['menus' => $menus, 'categories' => Category::orderBy('name')->get()]);
    }

    // CRUD admin
    public function index(Request $request)
    {
        $menus = Menu::with('category')
            ->when($request->cari, fn ($q, $kata) => $q->where('name', 'like', '%'.$kata.'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        return view('menu.form', ['menu' => new Menu(['is_available' => true]), 'categories' => Category::all()]);
    }

    public function store(Request $request)
    {
        Menu::create($this->data($request));

        return redirect()->route('admin.menu.index')->with('success', 'Menu ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('menu.form', ['menu' => $menu, 'categories' => Category::all()]);
    }

    public function update(Request $request, Menu $menu)
    {
        $oldImage = $menu->image;
        $menu->update($this->data($request));

        if ($oldImage && $oldImage !== $menu->image) {
            File::delete(public_path('uploads/'.$oldImage));
        }

        return redirect()->route('admin.menu.index')->with('success', 'Menu diperbarui.');
    }

    public function toggle(Menu $menu)
    {
        $menu->update(['is_available' => ! $menu->is_available]);

        return back()->with('success', $menu->name.($menu->is_available ? ' ditandai tersedia.' : ' ditandai habis.'));
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image) {
            File::delete(public_path('uploads/'.$menu->image));
        }
        $menu->delete();

        return back()->with('success', 'Menu dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:0|max:10000000',
            'image' => 'nullable|image|max:2048',
        ]);
        $data['is_available'] = $request->boolean('is_available');
        unset($data['image']);

        if ($file = $request->file('image')) {
            $data['image'] = $file->hashName();
            $file->move(public_path('uploads'), $data['image']);
        }

        return $data;
    }
}
