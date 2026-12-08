@extends('layouts.dashboard')

@section('title', 'Donasi Barang')
@section('section-name', 'Donasi Barang')

@section('dashboard-content')
<div class="dashboard-heading">
    <div>
        <span class="eyebrow">PENERIMAAN BARANG</span>
        <h1>Donasi Barang</h1>
        <p>Periksa pengajuan dan verifikasi barang setelah diterima panti.</p>
    </div>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Donatur</th>
                <th>Kebutuhan</th>
                <th>Jumlah</th>
                <th>Catatan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>
                        <strong>{{ $item['donatur'] }}</strong><br>
                        <a href="tel:{{ $item['telepon'] }}">{{ $item['telepon'] }}</a>
                    </td>
                    <td>{{ $item['nama_kebutuhan'] }}</td>
                    <td>{{ $item['jumlah'] }} unit</td>
                    <td>{{ $item['pesan'] ?: '—' }}</td>
                    <td>
                        <span class="status-badge status-{{ $item['status'] === 'received' ? 'verified' : 'pending' }}">
                            {{ $item['status'] === 'received' ? 'Diterima' : 'Menunggu penerimaan' }}
                        </span>
                        @if($item['received_at'])
                            <small class="muted">{{ \Illuminate\Support\Carbon::parse($item['received_at'])->format('d M Y H:i') }}</small>
                        @endif
                    </td>
                    <td>
                        @if($item['status'] === 'pending')
                            <form method="POST" action="{{ route('panti.goods-donations.verify', $item['id']) }}">
                                @csrf
                                <button class="button button-primary button-small" type="submit">Verifikasi penerimaan</button>
                            </form>
                        @else
                            <span class="muted">Terverifikasi</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-inline">Belum ada pengajuan donasi barang.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection