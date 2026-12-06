@extends('layout')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Kelola Menu</h4>
    <a class="btn btn-kopi" href="{{ route('admin.menu.create') }}">Tambah Menu</a>
</div>
<form method="get" action="{{ route('admin.menu.index') }}" class="d-flex gap-2 mb-3" style="max-width:480px">
    <input class="form-control" type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari menu...">
    <button class="btn btn-kopi">Cari</button>
</form>
<div class="table-responsive">
<table class="table align-middle">
    <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
    @foreach ($menus as $menu)
        <tr>
            <td>{{ $menu->name }}</td>
            <td>{{ $menu->category->name }}</td>
            <td>Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
            <td>
                <form method="post" action="{{ route('admin.menu.toggle', $menu) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm {{ $menu->is_available ? 'btn-success' : 'btn-secondary' }}">
                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                    </button>
                </form>
            </td>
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
