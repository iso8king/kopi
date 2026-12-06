@extends('layout')
@section('content')
<h4>Pesanan Saya</h4>
@forelse ($orders as $order)
    <div class="card p-3 mb-3">
        <strong>#{{ $order->id }} · {{ $order->created_at->format('d/m/Y H:i') }} · Meja: {{ $order->table_number }}</strong>
        @foreach ($order->items as $item)
            <div>{{ $item->qty }}x {{ $item->menu_name }}</div>
        @endforeach
        @if ($order->note)
            <div class="text-secondary">Catatan: {{ $order->note }}</div>
        @endif
        <div class="mt-2">Total: Rp{{ number_format($order->total, 0, ',', '.') }}
            <span class="badge text-bg-warning">{{ ucfirst($order->status) }}</span></div>
        <div class="d-flex gap-2 mt-2">
            <a class="btn btn-sm btn-outline-light" target="_blank" href="{{ route('orders.receipt', $order) }}">Cetak struk</a>
            @if ($order->status === 'menunggu')
                <form method="post" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-danger">Batalkan</button>
                </form>
            @endif
        </div>
    </div>
@empty
    <p>Belum ada pesanan.</p>
@endforelse
{{ $orders->links() }}
@endsection
