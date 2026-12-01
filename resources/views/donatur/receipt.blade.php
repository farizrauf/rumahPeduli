@extends('layouts.app')

@section('title', 'Bukti transaksi '.$donasi->kode_transaksi)

@section('content')
@php
    $isVerified = $donasi->status === 'verified';
    $isRejected = $donasi->status === 'rejected';
@endphp
<section class="receipt-page">
    <div class="receipt-card">
        <a class="receipt-back-link" href="{{ route('donatur.donations') }}">← Kembali ke riwayat donasi</a>

        <header class="receipt-summary">
            <div class="receipt-icon receipt-icon-{{ $donasi->status }}" aria-hidden="true">
                @if ($isVerified)
                    <svg viewBox="0 0 24 24" fill="none"><path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @elseif ($isRejected)
                    <svg viewBox="0 0 24 24" fill="none"><path d="m7 7 10 10M17 7 7 17" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                @else
                    <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="2"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @endif
            </div>
            <span class="receipt-kicker">{{ $isVerified ? 'PEMBAYARAN TERVERIFIKASI' : ($isRejected ? 'DONASI DITOLAK' : 'DONASI TERCATAT') }}</span>
            <p class="receipt-amount-label">{{ $isVerified ? 'Jumlah dibayarkan' : 'Nominal donasi' }}</p>
            <h1>Rp {{ number_format($donasi->nominal, 0, ',', '.') }}</h1>
            <p class="receipt-status-line">
                <span class="status-badge status-{{ $donasi->status }}">{{ $isVerified ? 'Berhasil' : ($isRejected ? 'Ditolak' : 'Menunggu verifikasi') }}</span>
            </p>
            <p class="receipt-reference">{{ $isVerified && $donasi->verified_at ? $donasi->verified_at->format('d M Y, H:i') : $donasi->created_at->format('d M Y, H:i') }} WIB <span>·</span> Ref: {{ $donasi->kode_transaksi }}</p>
            <p class="receipt-message">
                @if ($isVerified)
                    Terima kasih, donasi Anda telah diterima dan diverifikasi oleh Rumah Peduli.
                @elseif ($isRejected)
                    Donasi ini belum dapat diverifikasi. Silakan lihat catatan admin atau hubungi kami untuk informasi lebih lanjut.
                @else
                    Donasi Anda berhasil dicatat dan sedang menunggu verifikasi dari Rumah Peduli.
                @endif
            </p>
        </header>

        <section class="receipt-details" aria-labelledby="receipt-details-title">
            <h2 id="receipt-details-title">Detail transaksi</h2>
            <dl>
                <div class="receipt-row"><dt>Nama donatur</dt><dd>{{ $donasi->user->name }}</dd></div>
                <div class="receipt-row"><dt>Kampanye</dt><dd>{{ $donasi->kampanye->judul }}</dd></div>
                <div class="receipt-row"><dt>Panti</dt><dd>{{ $donasi->kampanye->panti->nama }}</dd></div>
                <div class="receipt-row"><dt>Nomor referensi</dt><dd>{{ $donasi->kode_transaksi }}</dd></div>
                <div class="receipt-row"><dt>Nominal</dt><dd>Rp {{ number_format($donasi->nominal, 0, ',', '.') }}</dd></div>
                <div class="receipt-row"><dt>Metode pembayaran</dt><dd>{{ $donasi->metode }}</dd></div>
                <div class="receipt-row"><dt>Tanggal donasi</dt><dd>{{ $donasi->created_at->format('d M Y, H:i') }} WIB</dd></div>
                @if ($isVerified && $donasi->verified_at)
                    <div class="receipt-row"><dt>Tanggal verifikasi</dt><dd>{{ $donasi->verified_at->format('d M Y, H:i') }} WIB</dd></div>
                @endif
                <div class="receipt-row"><dt>Status pembayaran</dt><dd><span class="status-badge status-{{ $donasi->status }}">{{ $isVerified ? 'Berhasil' : ($isRejected ? 'Ditolak' : 'Menunggu verifikasi') }}</span></dd></div>
            </dl>
        </section>

        @if ($donasi->catatan_admin)
            <p class="receipt-admin-note"><strong>Catatan admin:</strong> {{ $donasi->catatan_admin }}</p>
        @endif

        <div class="receipt-actions">
            <button class="button button-primary" type="button" onclick="window.print()">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 8V4h10v4M7 17H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2M7 14h10v7H7z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Cetak / simpan PDF
            </button>
            <a class="button button-outline" href="{{ route('donatur.donations') }}">Riwayat donasi</a>
        </div>
    </div>
</section>
@endsection
