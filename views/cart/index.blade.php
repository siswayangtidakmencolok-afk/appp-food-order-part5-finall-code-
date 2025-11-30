@extends('layout')

@section('content')
<div class="container mt-4">

    <h2>Keranjang Belanja</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(empty($cart))
        <p>Keranjang masih kosong.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @php $grandTotal = 0; @endphp

                @foreach($cart as $id => $item)
                    @php $lineTotal = $item['qty'] * $item['price']; @endphp
                    @php $grandTotal += $lineTotal; @endphp

                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['qty'] }}</td>
                        <td>Rp {{ number_format($item['price']) }}</td>
                        <td>Rp {{ number_format($lineTotal) }}</td>

                        <td>
                            <a href="{{ route('cart.remove', $id) }}" 
                               class="btn btn-danger btn-sm">
                               Hapus
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <h4>Total: Rp {{ number_format($grandTotal) }}</h4>

        <a href="{{ route('cart.checkout') }}" class="btn btn-success">
            Checkout
        </a>
    @endif

</div>
@endsection
