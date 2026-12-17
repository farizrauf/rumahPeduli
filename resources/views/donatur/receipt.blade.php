@extends('layouts.app')

@section('title', 'Bukti transaksi '.$donasi->kode_transaksi)

@section('content')
@php
    $isVerified = $donasi->status === 'verified';
    $isRejected = $donasi->status === 'rejected';
@endphp
<section class="receipt-page">
    <div class="receipt-card">
        <a class="receipt-back-link" href="{{ route('donatur.donations') }}">Kembali ke riwayat donasi</a>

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
            <button class="button button-outline" id="download-receipt-jpg" type="button">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Unduh JPG
            </button>
        </div>
        <p class="receipt-export-status" id="receipt-export-status" role="status" aria-live="polite"></p>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        var button = document.getElementById('download-receipt-jpg');
        var receipt = document.querySelector('.receipt-card');
        var exportStatus = document.getElementById('receipt-export-status');

        if (!button || !receipt || !exportStatus) return;

        function roundRect(context, x, y, width, height, radius) {
            context.beginPath();
            context.moveTo(x + radius, y);
            context.lineTo(x + width - radius, y);
            context.quadraticCurveTo(x + width, y, x + width, y + radius);
            context.lineTo(x + width, y + height - radius);
            context.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
            context.lineTo(x + radius, y + height);
            context.quadraticCurveTo(x, y + height, x, y + height - radius);
            context.lineTo(x, y + radius);
            context.quadraticCurveTo(x, y, x + radius, y);
            context.closePath();
        }

        function wrapText(context, text, maxWidth, font) {
            context.font = font;
            var words = text.split(/\s+/);
            var lines = [];
            var line = '';

            words.forEach(function (word) {
                if (context.measureText(word).width > maxWidth) {
                    if (line) {
                        lines.push(line);
                        line = '';
                    }
                    var fragment = '';
                    Array.from(word).forEach(function (character) {
                        if (fragment && context.measureText(fragment + character).width > maxWidth) {
                            lines.push(fragment);
                            fragment = character;
                        } else {
                            fragment += character;
                        }
                    });
                    line = fragment;
                    return;
                }

                var candidate = line ? line + ' ' + word : word;
                if (line && context.measureText(candidate).width > maxWidth) {
                    lines.push(line);
                    line = word;
                } else {
                    line = candidate;
                }
            });

            if (line) lines.push(line);
            return lines.length ? lines : [''];
        }

        function drawReceipt() {
            var canvas = document.createElement('canvas');
            var context = canvas.getContext('2d');
            if (!context) {
                exportStatus.textContent = 'Gagal menyiapkan gambar struk di browser ini.';
                return;
            }

            var scale = 2;
            var canvasWidth = 500;
            var cardX = 24;
            var cardTop = 20;
            var cardWidth = 452;
            var contentLeft = 48;
            var contentRight = 452;
            var contentWidth = contentRight - contentLeft;
            var regularFont = '400 11px Inter, Arial, sans-serif';
            var boldFont = '600 11px Inter, Arial, sans-serif';
            var detailRows = Array.from(receipt.querySelectorAll('.receipt-row')).map(function (row) {
                return {
                    label: row.querySelector('dt').textContent.trim(),
                    value: row.querySelector('dd').textContent.trim()
                };
            });
            var message = receipt.querySelector('.receipt-message').textContent.trim().replace(/\s+/g, ' ');
            var noteElement = receipt.querySelector('.receipt-admin-note');
            var note = noteElement ? noteElement.textContent.trim() : '';
            var status = receipt.querySelector('.receipt-icon').classList.contains('receipt-icon-verified')
                ? 'verified'
                : (receipt.querySelector('.receipt-icon').classList.contains('receipt-icon-rejected') ? 'rejected' : 'pending');
            var measureCanvas = document.createElement('canvas');
            var measureContext = measureCanvas.getContext('2d');
            if (!measureContext) {
                exportStatus.textContent = 'Gagal menyiapkan gambar struk di browser ini.';
                return;
            }

            var messageLines = wrapText(measureContext, message, contentWidth - 16, regularFont);
            var rows = detailRows.map(function (row) {
                var labelLines = wrapText(measureContext, row.label, 150, regularFont);
                var valueLines = wrapText(measureContext, row.value, 230, boldFont);
                return {
                    labelLines: labelLines,
                    valueLines: valueLines,
                    height: Math.max(labelLines.length, valueLines.length) * 14 + 8
                };
            });
            var noteLines = note ? wrapText(measureContext, note, contentWidth - 24, regularFont) : [];
            var messageY = 208;
            var sectionTitleY = messageY + messageLines.length * 15 + 20;
            var rowsY = sectionTitleY + 17;
            var rowsHeight = rows.reduce(function (total, row) { return total + row.height; }, 0);
            var noteTop = rowsY + rowsHeight + (note ? 10 : 0);
            var noteHeight = note ? noteLines.length * 14 + 20 : 0;
            var cardBottom = (note ? noteTop + noteHeight : rowsY + rowsHeight) + 18;

            canvas.width = canvasWidth * scale;
            canvas.height = Math.ceil((cardBottom + cardTop) * scale);
            context = canvas.getContext('2d');
            context.scale(scale, scale);
            context.fillStyle = '#f4f6f2';
            context.fillRect(0, 0, canvasWidth, cardBottom + cardTop);
            roundRect(context, cardX, cardTop, cardWidth, cardBottom - cardTop, 16);
            context.fillStyle = '#ffffff';
            context.fill();
            context.strokeStyle = '#e8ece8';
            context.lineWidth = 1;
            context.stroke();

            var iconCenterX = canvasWidth / 2;
            var iconCenterY = 50;
            context.beginPath();
            context.arc(iconCenterX, iconCenterY, 24, 0, Math.PI * 2);
            context.fillStyle = status === 'verified' ? '#e8f7ef' : (status === 'rejected' ? '#fff0ef' : '#fff6df');
            context.fill();
            context.strokeStyle = status === 'verified' ? '#2fa368' : (status === 'rejected' ? '#b42318' : '#a56c00');
            context.lineWidth = 2.5;
            context.lineCap = 'round';
            context.lineJoin = 'round';
            context.beginPath();
            if (status === 'verified') {
                context.moveTo(iconCenterX - 10, iconCenterY);
                context.lineTo(iconCenterX - 3, iconCenterY + 7);
                context.lineTo(iconCenterX + 11, iconCenterY - 8);
            } else if (status === 'rejected') {
                context.moveTo(iconCenterX - 7, iconCenterY - 7);
                context.lineTo(iconCenterX + 7, iconCenterY + 7);
                context.moveTo(iconCenterX + 7, iconCenterY - 7);
                context.lineTo(iconCenterX - 7, iconCenterY + 7);
            } else {
                context.arc(iconCenterX, iconCenterY, 11, 0, Math.PI * 2);
                context.moveTo(iconCenterX, iconCenterY - 6);
                context.lineTo(iconCenterX, iconCenterY);
                context.lineTo(iconCenterX + 5, iconCenterY + 3);
            }
            context.stroke();

            context.textAlign = 'center';
            context.fillStyle = '#6b7c74';
            context.font = '700 9px Inter, Arial, sans-serif';
            context.fillText(receipt.querySelector('.receipt-kicker').textContent.trim(), iconCenterX, 91);
            context.font = regularFont;
            context.fillText(receipt.querySelector('.receipt-amount-label').textContent.trim(), iconCenterX, 109);
            context.fillStyle = '#1a3c2e';
            context.font = '700 26px Inter, Arial, sans-serif';
            context.fillText(receipt.querySelector('.receipt-summary h1').textContent.trim(), iconCenterX, 143);

            var statusLabel = receipt.querySelector('.receipt-status-line').textContent.trim();
            context.font = '700 10px Inter, Arial, sans-serif';
            var badgeWidth = context.measureText(statusLabel).width + 20;
            roundRect(context, iconCenterX - badgeWidth / 2, 153, badgeWidth, 21, 11);
            context.fillStyle = status === 'verified' ? '#d1fae5' : (status === 'rejected' ? '#fee2e2' : '#fef3c7');
            context.fill();
            context.fillStyle = status === 'verified' ? '#065f46' : (status === 'rejected' ? '#991b1b' : '#92400e');
            context.fillText(statusLabel, iconCenterX, 167);

            context.fillStyle = '#6b7c74';
            context.font = regularFont;
            context.fillText(receipt.querySelector('.receipt-reference').textContent.trim().replace(/\s+/g, ' '), iconCenterX, 190);
            messageLines.forEach(function (line, index) {
                context.fillText(line, iconCenterX, messageY + index * 15);
            });

            context.textAlign = 'left';
            context.fillStyle = '#1a3c2e';
            context.font = '700 12px Inter, Arial, sans-serif';
            context.fillText('Detail transaksi', contentLeft, sectionTitleY);
            context.strokeStyle = '#e1eee8';
            context.beginPath();
            context.moveTo(contentLeft, sectionTitleY + 7);
            context.lineTo(contentRight, sectionTitleY + 7);
            context.stroke();

            var rowY = rowsY;
            rows.forEach(function (row, index) {
                context.font = regularFont;
                context.fillStyle = '#6b7c74';
                row.labelLines.forEach(function (line, lineIndex) {
                    context.textAlign = 'left';
                    context.fillText(line, contentLeft, rowY + 11 + lineIndex * 14);
                });
                context.font = boldFont;
                context.fillStyle = '#1a3c2e';
                context.textAlign = 'right';
                row.valueLines.forEach(function (line, lineIndex) {
                    context.fillText(line, contentRight, rowY + 11 + lineIndex * 14);
                });
                rowY += row.height;
                if (index < rows.length - 1) {
                    context.strokeStyle = '#f0f3f1';
                    context.beginPath();
                    context.moveTo(contentLeft, rowY - 3);
                    context.lineTo(contentRight, rowY - 3);
                    context.stroke();
                }
            });

            if (note) {
                roundRect(context, contentLeft, noteTop, contentWidth, noteHeight, 8);
                context.fillStyle = '#fff6df';
                context.fill();
                context.fillStyle = '#78530c';
                context.font = regularFont;
                noteLines.forEach(function (line, index) {
                    context.textAlign = 'left';
                    context.fillText(line, contentLeft + 12, noteTop + 16 + index * 14);
                });
            }

            return canvas;
        }

        button.addEventListener('click', function () {
            exportStatus.textContent = '';
            var canvas = drawReceipt();
            if (!canvas) return;
            if (typeof canvas.toBlob !== 'function') {
                exportStatus.textContent = 'Unduh JPG tidak didukung oleh browser ini.';
                return;
            }

            button.disabled = true;
            canvas.toBlob(function (blob) {
                button.disabled = false;
                if (!blob) {
                    exportStatus.textContent = 'Gagal membuat gambar JPG. Silakan coba lagi.';
                    return;
                }

                var link = document.createElement('a');
                var reference = receipt.querySelector('.receipt-reference').textContent.match(/TRX-[A-Z0-9-]+/);
                link.href = URL.createObjectURL(blob);
                link.download = 'bukti-transaksi-' + (reference ? reference[0] : 'donasi') + '.jpg';
                link.click();
                window.setTimeout(function () { URL.revokeObjectURL(link.href); }, 1000);
            }, 'image/jpeg', 0.88);
        });
    })();
</script>
@endpush
