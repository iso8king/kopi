@extends('layout')
@section('content')
<h4>Keranjang</h4>
@if ($menus->isEmpty())
    <p>Keranjang kosong. <a href="{{ route('home') }}">Lihat menu</a></p>
@else
    <div class="table-responsive">
    <table class="table align-middle">
        <tr><th>Menu</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
        @foreach ($menus as $menu)
            <tr>
                <td>{{ $menu->name }}</td>
                <td>
                    <form method="post" action="{{ route('cart.update', $menu) }}">
                        @csrf @method('PATCH')
                        <input class="form-control" style="width:80px" type="number" name="qty" min="1" max="50"
                               value="{{ $cart[$menu->id] }}" onchange="this.form.submit()">
                    </form>
                </td>
                <td>Rp{{ number_format($menu->price * $cart[$menu->id], 0, ',', '.') }}</td>
                <td>
                    <form method="post" action="{{ route('cart.remove', $menu) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    </div>
    <h5>Total: Rp{{ number_format($total, 0, ',', '.') }}</h5>
    <form method="post" action="{{ route('checkout') }}" class="mt-3" style="max-width:420px">
        @csrf
        <input class="form-control mb-2" name="table_number" value="{{ old('table_number') }}" placeholder="Nomor meja / bawa pulang" maxlength="20" required>
        <textarea class="form-control mb-2" name="note" rows="2" maxlength="255" placeholder="Catatan (contoh: less sugar, tanpa es)">{{ old('note') }}</textarea>
        <button class="btn btn-kopi">Pesan</button>
    </form>
@endif
@endsection
