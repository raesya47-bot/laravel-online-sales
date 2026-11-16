
@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="card">
    <h1>Riwayat Pesanan</h1>

    @forelse($orders as $order)
        <div style="padding:15px 0;border-bottom:1px solid #ddd">
            <strong>{{ $order->code }}</strong>

            <p>
                Tanggal:
                {{ $order->ordered_at->format('d-m-Y H:i') }}
            </p>

            <p>
                Total:
                Rp{{ number_format($order->grand_total, 0, ',', '.') }}
            </p>

            <p>Status: <strong>{{ ucfirst($order->status) }}</strong></p>

            <a class="btn" href="{{ route('orders.show', $order) }}">
                Lihat Detail
            </a>
        </div>
    @empty
        <p>Belum ada pesanan.</p>
    @endforelse

    <div style="margin-top:20px">
        {{ $orders->links() }}
    </div>
</div>
@endsection
