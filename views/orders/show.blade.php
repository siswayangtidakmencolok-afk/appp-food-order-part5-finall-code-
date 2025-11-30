@extends('layout')

@section('content')
<div class="container mt-4">

    <h3>Detail Pesanan #{{ $order->id }}</h3>
    <hr>

    <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
    <p><strong>No HP:</strong> {{ $order->customer_phone }}</p>
    <p><strong>Alamat:</strong> {{ $order->customer_address }}</p>

    <h4 class="mt-4">Daftar Menu</h4>

    @foreach ($order->items as $item)
        <div class="card mb-2">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <h5>{{ $item->nama }}</h5>
                    <p>Harga: Rp {{ number_format($item->harga) }}</p>
                    <p>Qty: {{ $item->qty }}</p>
                </div>

                <!-- Checkbox -->
                <div>
                    <input type="checkbox"> Pesanan sudah diterima
                </div>
            </div>
        </div>
    @endforeach

    <h4 class="mt-3">
        Total: <strong>Rp {{ number_format($order->total_price) }}</strong>
    </h4>

</div>
@endsection
