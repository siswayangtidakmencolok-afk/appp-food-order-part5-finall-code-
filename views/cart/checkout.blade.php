@extends('layout')

@section('content')
<div class="container mt-4">

    <h2>Checkout</h2>

    @if(empty($cart))
        <p>Tidak ada item untuk checkout.</p>

        <a href="{{ url('/menu') }}" class="btn btn-primary">
            Kembali ke Menu
        </a>
    @else

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @php $grandTotal = 0; @endphp

                @foreach($cart as $item)
                    @php $lineTotal = $item['qty'] * $item['price']; @endphp
                    @php $grandTotal += $lineTotal; @endphp

                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['qty'] }}</td>
                        <td>Rp {{ number_format($item['price']) }}</td>
                        <td>Rp {{ number_format($lineTotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h4>Total Pembayaran: Rp {{ number_format($grandTotal) }}</h4>

        <form action="{{ route('order.store') }}" method="POST">
            @csrf
            <button class="btn btn-success">
                Buat Pesanan
            </button>
        </form>

    @endif

</div>
@endsection
