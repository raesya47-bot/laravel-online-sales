@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('content')

<div class="card">
    <h1>Daftar Transaksi</h1>

    <form method="GET" action="{{ route('admin.orders.index') }}">
        <input type="text" name="q"
            value="{{ request('q') }}"
            placeholder="Cari kode atau nama pelanggan">

        <select name="status">
            <option value="">Semua Status</option>
            @foreach(['pending','confirmed','processed','shipped','completed','cancelled'] as $status)
                <option value="{{ $status }}"
                    @selected(request('status') == $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari</button>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pesanan</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $order->code }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->ordered_at->format('d/m/Y H:i') }}</td>
                <td>Rp{{ number_format($order->grand_total,0,',','.') }}</td>
                <td>{{ strtoupper($order->status) }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}">
                        Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Belum ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
</div>

@endsection
