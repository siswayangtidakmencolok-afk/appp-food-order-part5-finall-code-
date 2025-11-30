@extends('layout')

@section('content')

<div class="container mt-5">
    <h2>{{ $menu->nama }}</h2>

    <img src="{{ asset('storage/' . $menu->gambar) }}" 
         class="img-fluid mb-3" 
         alt="{{ $menu->nama }}">

    <p>{{ $menu->deskripsi }}</p>

    <h4>Harga: Rp {{ number_format($menu->harga) }}</h4>

    <form action="{{ route('cart.add', $menu->id) }}" method="POST">
        @csrf
        <button class="btn btn-primary">Tambah ke Keranjang</button>
    </form>

    <a href="{{ route('order.now', $menu->id) }}" class="btn btn-success mt-3">
        Pesan Sekarang
    </a>

</div>

@endsection
