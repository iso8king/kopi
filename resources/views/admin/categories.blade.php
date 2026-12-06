@extends('layout')
@section('content')
<h4>Kategori</h4>
<form method="post" action="{{ route('admin.categories.store') }}" class="d-flex gap-2 mb-3">
    @csrf
    <input class="form-control" name="name" placeholder="Nama kategori" required>
    <button class="btn btn-kopi">Tambah</button>
</form>
<table class="table align-middle">
    <tr><th>Nama</th><th>Jumlah Menu</th><th>Aksi</th></tr>
    @foreach ($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>{{ $category->menus_count }}</td>
            <td>
                <form method="post" action="{{ route('admin.categories.destroy', $category) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
