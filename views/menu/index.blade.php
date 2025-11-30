@extends('layout')

@section('content')

<div class="container mt-5">
    <h1 class="mb-4">Daftar Menu Makanan</h1>

    <div class="row">
        @forelse ($menus as $menu)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ asset('storage/' . $menu->gambar) }}" class="card-img-top" alt="{{ $menu->nama }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $menu->nama }}</h5>
                        <p class="card-text">{{ $menu->deskripsi }}</p>
                        <p><strong>Rp {{ number_format($menu->harga) }}</strong></p>

                        <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary">Tambahkan ke Keranjang</button>
                        </form>

                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Tidak ada menu tersedia.</p>
        @endforelse
    </div>
</div>

@endsection
