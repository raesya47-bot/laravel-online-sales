@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')

<div class="card">
    <h1>{{ $order->code }}</h1>

    <h3>Informasi Pelanggan</h3>
    <p>Nama: {{ $order->user->name }}</p>
    <p>Penerima: {{ $order->recipient_name }}</p>
    <p>Telepon: {{ $order->phone }}</p>
    <p>Alamat: {{ $order->address }}</p>

    <hr>

    <h3>Informasi Pengiriman</h3>
    <p>{{ $order->shipping_courier }} - {{ $order->shipping_service }}</p>
    <p>{{ $order->shipping_eta }}</p>
    <p>Status: <strong>{{ strtoupper($order->status) }}</strong></p>
</div>

<div class="card">
    <h3>Rincian Produk</h3>

    <table>
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product_name }}</td>
            <td>Rp{{ number_format($item->price,0,',','.') }}</td>
            <td>{{ $item->quantity }}</td>
            <td>Rp{{ number_format($item->subtotal,0,',','.') }}</td>
        </tr>
        @endforeach
    </table>

    <p>Subtotal: Rp{{ number_format($order->subtotal,0,',','.') }}</p>
    <p>Ongkir: Rp{{ number_format($order->shipping_cost,0,',','.') }}</p>

    <h3>Total: Rp{{ number_format($order->grand_total,0,',','.') }}</h3>
</div>

<div class="card">
    <h3>Aksi Admin</h3>

    @if($order->status === 'pending')
    <form method="POST" action="{{ route('admin.orders.confirm',$order) }}">
        @csrf
        @method('PATCH')
        <button type="submit">Validasi Pesanan</button>
    </form>
    @endif

    @if(in_array($order->status,['pending','confirmed']))
    <form method="POST" action="{{ route('admin.orders.cancel',$order) }}">
        @csrf
        @method('PATCH')
        <button type="submit">Batalkan & Kembalikan Stok</button>
    </form>
    @endif

    @if(in_array($order->status,['confirmed','processed','shipped']))
    <form method="POST" action="{{ route('admin.orders.status',$order) }}">
        @csrf
        @method('PATCH')

        <select name="status">
            @if($order->status === 'confirmed')
                <option value="processed">Processed</option>
            @elseif($order->status === 'processed')
                <option value="shipped">Shipped</option>
            @elseif($order->status === 'shipped')
                <option value="completed">Completed</option>
            @endif
        </select>

        <button type="submit">Update Status</button>
    </form>
    @endif
</div>

@endsection