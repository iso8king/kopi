@extends('layout')
@section('content')
<h4>Pesanan Saya</h4>
@forelse ($orders as $order)
    <div class="card p-3 mb-3">
        <strong>#{{ $order->id }} · {{ $order->created_at->format('d/m/Y H:i') }} · Meja: {{ $order->table_number }}</strong>
        @foreach ($order->items as $item)
            <div>{{ $item->qty }}x {{ $item->menu_name }}</div>
        @endforeach
        <div class="mt-2">Total: Rp{{ number_format($order->total, 0, ',', '.') }}
            <span class="badge text-bg-warning">{{ ucfirst($order->status) }}</span></div>
    </div>
@empty
    <p>Belum ada pesanan.</p>
@endforelse
{{ $orders->links() }}
@endsection
