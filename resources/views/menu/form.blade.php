@extends('layout')
@section('content')
<form method="post" enctype="multipart/form-data" class="card p-4 mx-auto" style="max-width:500px"
      action="{{ $menu->exists ? route('admin.menu.update', $menu) : route('admin.menu.store') }}">
    @csrf
    @if ($menu->exists) @method('PUT') @endif
    <h4>{{ $menu->exists ? 'Edit' : 'Tambah' }} Menu</h4>
    <label class="mt-2">Nama</label>
    <input class="form-control" name="name" value="{{ old('name', $menu->name) }}" required>
    <label class="mt-2">Kategori</label>
    <select class="form-select" name="category_id" required>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $menu->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <label class="mt-2">Harga</label>
    <input class="form-control" type="number" name="price" min="0" value="{{ old('price', $menu->price) }}" required>
    <label class="mt-2">Foto (maks. 2 MB)</label>
    <input class="form-control" type="file" name="image" accept="image/*">
    <div class="form-check my-3">
        <input class="form-check-input" type="checkbox" name="is_available" value="1" id="tersedia" @checked(old('is_available', $menu->is_available))>
        <label class="form-check-label" for="tersedia">Tersedia</label>
    </div>
    <button class="btn btn-kopi">Simpan</button>
</form>
@endsection
