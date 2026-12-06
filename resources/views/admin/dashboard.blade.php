@extends('layout')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-6"><div class="card p-3">Pesanan hari ini<h3>{{ $todayCount }}</h3></div></div>
    <div class="col-6"><div class="card p-3">Pendapatan hari ini<h3>Rp{{ number_format($todayIncome, 0, ',', '.') }}</h3></div></div>
</div>
<h4>Pesanan Masuk</h4>
<div class="table-responsive">
<table class="table align-middle">
    <tr><th>#</th><th>Pelanggan</th><th>Meja</th><th>Item</th><th>Catatan</th><th>Total</th><th>Status</th><th></th></tr>
    @foreach ($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->user->name }}</td>
            <td>{{ $order->table_number }}</td>
            <td>@foreach ($order->items as $item)<div>{{ $item->qty }}x {{ $item->menu_name }}</div>@endforeach</td>
            <td>{{ $order->note ?: '-' }}</td>
            <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
            <td>
                <form method="post" action="{{ route('admin.orders.status', $order) }}">
                    @csrf @method('PATCH')
                    <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
                        @foreach (\App\Models\Order::STATUSES as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </form>
            </td>
            <td><a class="btn btn-sm btn-outline-light" target="_blank" href="{{ route('orders.receipt', $order) }}">Struk</a></td>
        </tr>
    @endforeach
</table>
</div>
{{ $orders->links() }}
@endsection
