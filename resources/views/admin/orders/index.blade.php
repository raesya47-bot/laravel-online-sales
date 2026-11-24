@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')

<div class="card">
    <h1>Transaksi</h1>

    <form method="GET">
        <input name="q" value="{{ request('q') }}"
            placeholder="Kode / pelanggan">

        <select name="status">
            <option value="">Semua status</option>
            @foreach(['pending','confirmed','processed','shipped','completed','cancelled'] as $status)
                <option value="{{ $status }}"
                    @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filter</button>
    </form>
</div>

<div class="card">
    <table>
        <tr>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @forelse($orders as $order)
        <tr>
            <td>{{ $order->code }}</td>
            <td>{{ $order->user->name }}</td>
            <td>{{ $order->ordered_at->format('d-m-Y H:i') }}</td>
            <td>Rp{{ number_format($order->grand_total,0,',','.') }}</td>
            <td>{{ strtoupper($order->status) }}</td>
            <td>
                <a href="{{ route('admin.orders.show',$order) }}">Detail</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">Belum ada transaksi.</td>
        </tr>
        @endforelse
    </table>5

    {{ $orders->links() }}
</div>

@endsection