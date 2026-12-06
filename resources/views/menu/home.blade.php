@extends('layout')
@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-sm {{ request('kategori') ? 'btn-outline-light' : 'btn-kopi' }}" href="{{ route('home') }}">Semua</a>
    @foreach ($categories as $category)
        <a class="btn btn-sm {{ request('kategori') == $category->id ? 'btn-kopi' : 'btn-outline-light' }}"
           href="{{ route('home', ['kategori' => $category->id]) }}">{{ $category->name }}</a>
    @endforeach
</div>
<div class="row g-3">
    @forelse ($menus as $menu)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100">
                @if ($menu->image)
                    <img class="card-img-top foto" src="{{ asset('uploads/'.$menu->image) }}" alt="{{ $menu->name }}">
                @else
                    <div class="foto d-flex align-items-center justify-content-center fs-1">☕</div>
                @endif
                <div class="card-body d-flex flex-column">
                    <small class="text-secondary">{{ $menu->category->name }}</small>
                    <h6>{{ $menu->name }}</h6>
                    <p>Rp{{ number_format($menu->price, 0, ',', '.') }}</p>
                    <div class="mt-auto">
                        @guest
                            <a class="btn btn-sm btn-kopi w-100" href="{{ route('login') }}">Login untuk pesan</a>
                        @else
                            @unless (auth()->user()->isAdmin())
                                <form method="post" action="{{ route('cart.add', $menu) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-kopi w-100">+ Keranjang</button>
                                </form>
                            @endunless
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p>Belum ada menu.</p>
    @endforelse
</div>
@endsection
