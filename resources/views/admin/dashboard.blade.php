@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="card">
    <h1>Dashboard Admin</h1>
    <p>Ringkasan informasi penjualan dan transaksi.</p>

    <div class="grid">
        <div class="card">
            <h3>{{ $productCount }}</h3>
            <p>Total Produk</p>
        </div>

        <div class="card">
            <h3>{{ $lowStockCount }}</h3>
            <p>Stok Rendah</p>
        </div>

        <div class="card">
            <h3>{{ $pendingOrderCount }}</h3>
            <p>Pesanan Pending</p>
        </div>

        <div class="card">
            <h3>Rp{{ number_format($todaySales, 0, ',', '.') }}</h3>
            <p>Penjualan Hari Ini</p>
        </div>
    </div>
</div>

<div class="card">
    <h3>Transaksi Terbaru</h3>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($latestOrders as $order)
            <tr>
                <td>{{ $order->code }}</td>
                <td>{{ $order->user->name }}</td>
                <td>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</td>
                <td>{{ strtoupper($order->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Belum ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection