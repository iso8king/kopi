<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk #{{ $order->id }}</title>
    <style>
        body { font-family: monospace; max-width: 320px; margin: 20px auto; color: #000; background: #fff; }
        h3, p { text-align: center; margin: 4px 0; }
        hr { border: 0; border-top: 1px dashed #000; }
        .baris { display: flex; justify-content: space-between; gap: 8px; }
        button { width: 100%; padding: 8px; margin-top: 16px; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <h3>COFFEE CORNER</h3>
    <p>Struk Pesanan #{{ $order->id }}</p>
    <p>{{ $order->created_at->format('d/m/Y H:i') }}</p>
    <hr>
    <div>Pelanggan: {{ $order->user->name }}</div>
    <div>Meja: {{ $order->table_number }}</div>
    @if ($order->note)
        <div>Catatan: {{ $order->note }}</div>
    @endif
    <hr>
    @foreach ($order->items as $item)
        <div class="baris">
            <span>{{ $item->qty }}x {{ $item->menu_name }}</span>
            <span>{{ number_format($item->price * $item->qty, 0, ',', '.') }}</span>
        </div>
    @endforeach
    <hr>
    <div class="baris"><strong>TOTAL</strong><strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong></div>
    <div>Status: {{ ucfirst($order->status) }}</div>
    <hr>
    <p>Terima kasih!</p>
    <button onclick="window.print()">Cetak</button>
</body>
</html>
