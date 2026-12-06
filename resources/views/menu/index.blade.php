@extends('layout')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Kelola Menu</h4>
    <a class="btn btn-kopi" href="{{ route('admin.menu.create') }}">Tambah Menu</a>
</div>
<div class="table-responsive">
<table class="table align-middle">
    <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
    @foreach ($menus as $menu)
        <tr>
            <td>{{ $menu->name }}</td>
            <td>{{ $menu->category->name }}</td>
            <td>Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
            <td>{{ $menu->is_available ? 'Tersedia' : 'Habis' }}</td>
            <td class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-light" href="{{ route('admin.menu.edit', $menu) }}">Edit</a>
                <form method="post" action="{{ route('admin.menu.destroy', $menu) }}" onsubmit="return confirm('Hapus menu ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</div>
{{ $menus->links() }}
@endsection
