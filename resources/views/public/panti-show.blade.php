@extends('layouts.app')
@section('title', $panti->nama)
@section('content')

{{-- ─── HERO ─── --}}
<section class="panti-detail-hero">
    <div class="container">
        {{-- Breadcrumb --}}
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            <a href="{{ route('panti.index') }}">Panti</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            <span>{{ $panti->nama }}</span>
        </div>

        <div class="panti-detail-grid">
            {{-- Photo --}}
            <div class="panti-detail-photo">
                <img src="{{ $panti->foto ? \Illuminate\Support\Facades\Storage::disk('public')->url($panti->foto) : asset('assets/figma/panti-1.jpeg') }}" alt="{{ $panti->nama }}">
                <div class="panti-detail-photo-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    {{ $panti->jumlah_anak }} Anak &nbsp;·&nbsp; bertumbuh bersama
                </div>
            </div>

            {{-- Info --}}
            <div class="panti-detail-info">
                <div class="panti-verified-pill">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Panti Terverifikasi
                </div>
                <h1>{{ $panti->nama }}</h1>
                <div class="panti-location-detail">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    {{ $panti->kota }}
                </div>
                @if($panti->needs->where('status','dibutuhkan')->isNotEmpty())
                <div class="panti-priority-need">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    Kebutuhan {{ $panti->needs->where('status','dibutuhkan')->first()?->kategori ?? 'Harian' }}
                </div>
                @endif
                <p>{{ $panti->deskripsi }}</p>
                <div class="panti-detail-actions">
                    @if($panti->campaigns->isNotEmpty())
                    <a class="btn btn-primary" href="{{ auth()->check() && auth()->user()->role === 'donatur' ? route('donatur.donate', $panti->campaigns->first()) : (auth()->check() ? route('campaigns.show', $panti->campaigns->first()) : route('login')) }}">
                        Donasi Sekarang
                    </a>
                    @endif
                    <button class="btn btn-outline" type="button" data-share-title="{{ $panti->nama }}">
                        Bagikan
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ─── SUPPORT SECTION ─── --}}
@php($campaign = $panti->campaigns->first())
@if($campaign)
    @php($raised = $campaign->donasi()->where('status', 'verified')->sum('nominal'))
    @php($progress = $campaign->target_dana > 0 ? min(100, round($raised / $campaign->target_dana * 100)) : 0)
    @php($donorCount = $campaign->donasi()->where('status', 'verified')->count())
    @php($remaining = max(0, $campaign->target_dana - $raised))
@endif
@if($campaign || $panti->needs->isNotEmpty())
<section class="donation-section">
    <div class="container">
        <div class="donation-section-header">
            <div class="eyebrow" style="justify-content:center"><span class="eyebrow-line"></span> Hadirkan kebaikan hari ini</div>
            <h2>Bantu Penuhi Kebutuhan Mereka</h2>
            <p>Satu donasi, langkah nyata untuk nutrisi yang lebih baik dan pendidikan yang berkelanjutan.</p>
        </div>

        <div class="need-support-layout {{ $campaign ? '' : 'needs-only' }}">
            @if($campaign)
            <div class="need-support-fund">
                <div class="need-support-progress-heading">
                    <div>
                        <span class="need-support-label">Terkumpul</span>
                        <strong class="need-support-total">Rp {{ number_format($raised, 0, ',', '.') }}</strong>
                    </div>
                    <span class="need-support-percent">{{ $progress }}%</span>
                </div>
                <div class="progress-bar" role="progressbar" aria-label="Progres donasi" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar-fill" style="width:{{ $progress }}%"></div>
                </div>
                <div class="need-support-target">
                    <span>Target</span>
                    <strong>Rp {{ number_format($campaign->target_dana, 0, ',', '.') }}</strong>
                </div>
                <div class="donation-donors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span><strong>{{ $donorCount }} Donatur</strong> telah ikut membantu</span>
                </div>
                @if($remaining > 0)
                <div class="donation-still-needed">
                    <strong>Masih dibutuhkan Rp {{ number_format($remaining, 0, ',', '.') }}</strong>
                    <p>Dukungan kamu berarti bagi keseharian dan masa depan {{ $panti->jumlah_anak }} anak di {{ $panti->nama }}.</p>
                </div>
                @endif
            </div>
            @endif

            <div class="need-support-items" id="needs-section">
                <div class="need-support-items-heading">
                    <div>
                        <span class="eyebrow"><span class="eyebrow-line"></span> Dukungan langsung</span>
                        <h3>Kebutuhan panti</h3>
                    </div>
                    @if($panti->needs->isNotEmpty())
                        <span class="need-support-count">{{ $panti->needs->count() }} kebutuhan</span>
                    @endif
                </div>

                @if($panti->needs->isNotEmpty())
                <div class="needs-grid">
                    @foreach($panti->needs as $need)
                    <div class="need-card">
                        <div class="need-card-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        </div>
                        <h4>{{ $need->nama_barang }}</h4>
                        <p>{{ $need->kategori ?? 'Kebutuhan harian' }}</p>
                        @if($need->jumlah)
                        <div class="need-card-detail">{{ $need->jumlah }} unit dibutuhkan</div>
                        @endif
                    </div>
                    @endforeach
                </div>
                <div class="needs-actions">
                    <button class="btn btn-primary btn-wide" type="button" data-dialog-open="goods-donation-dialog" aria-controls="goods-donation-dialog">
                        Donasi kebutuhan
                    </button>
                </div>

                <dialog class="donation-dialog" id="goods-donation-dialog" aria-labelledby="goods-donation-title">
                    <div class="donation-dialog-content">
                        <div class="donation-dialog-header">
                            <div>
                                <span class="eyebrow">DONASI BARANG</span>
                                <h2 id="goods-donation-title">Kebutuhan panti</h2>
                            </div>
                            <button class="item-edit-close" type="button" data-dialog-close aria-label="Tutup form donasi kebutuhan">×</button>
                        </div>
                        <div class="goods-stepper" aria-label="Tahapan formulir donasi">
                            <span class="active" data-goods-progress></span>
                            <span data-goods-progress></span>
                            <span data-goods-progress></span>
                        </div>
                        <p class="goods-step-caption" data-goods-caption>Informasi donatur</p>
                        <form method="POST" action="{{ route('needs.donate', $panti) }}" class="need-donation-form" id="goods-donation-form">
                            @csrf
                            <section class="goods-form-step" data-goods-step="0">
                                <label>
                                    Nama lengkap
                                    <input name="nama" value="{{ old('nama') }}" maxlength="150" autocomplete="name" required>
                                </label>
                                <label>
                                    Nomor WhatsApp
                                    <input type="tel" name="telepon" value="{{ old('telepon') }}" maxlength="30" autocomplete="tel" required>
                                </label>
                                <button class="btn btn-primary btn-wide" type="button" data-goods-next>Lanjut</button>
                            </section>
                            <section class="goods-form-step" data-goods-step="1" hidden>
                                <label>
                                    Pilih kebutuhan
                                    <select name="kebutuhan_id" id="goods-need-select" required>
                                        <option value="">Pilih barang yang ingin didonasikan</option>
                                        @foreach($panti->needs as $need)
                                            <option value="{{ $need->id }}" data-quantity="{{ $need->jumlah }}" @selected((string) old('kebutuhan_id') === (string) $need->id)>{{ $need->nama_barang }} · {{ $need->jumlah }} unit dibutuhkan</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label>
                                    Jumlah barang
                                    <input type="number" name="jumlah" id="goods-quantity" min="1" value="{{ old('jumlah', 1) }}" required>
                                    <small class="goods-field-hint" id="goods-quantity-hint">Pilih kebutuhan untuk melihat jumlah yang diperlukan.</small>
                                </label>
                                <label>
                                    Catatan <span class="optional">Opsional</span>
                                    <textarea name="pesan" rows="3" maxlength="1000" placeholder="Tambahkan informasi penyerahan barang">{{ old('pesan') }}</textarea>
                                </label>
                                <div class="goods-form-actions">
                                    <button class="btn btn-outline btn-sm" type="button" data-goods-back>Kembali</button>
                                    <button class="btn btn-primary btn-sm" type="button" data-goods-next>Lanjut</button>
                                </div>
                            </section>
                            <section class="goods-form-step" data-goods-step="2" hidden>
                                <h3 class="goods-review-title">Periksa pengajuan</h3>
                                <dl class="goods-review-list">
                                    <div><dt>Nama</dt><dd data-goods-review="nama"></dd></div>
                                    <div><dt>Nomor WhatsApp</dt><dd data-goods-review="telepon"></dd></div>
                                    <div><dt>Kebutuhan</dt><dd data-goods-review="kebutuhan"></dd></div>
                                    <div><dt>Jumlah</dt><dd data-goods-review="jumlah"></dd></div>
                                </dl>
                                <p class="goods-review-note">Pengelola panti akan memverifikasi barang setelah diterima.</p>
                                <div class="goods-form-actions">
                                    <button class="btn btn-outline btn-sm" type="button" data-goods-back>Kembali</button>
                                    <button class="btn btn-primary btn-sm" type="submit">Kirim pengajuan</button>
                                </div>
                            </section>
                        </form>
                    </div>
                </dialog>
                @else
                <p class="need-support-empty">Belum ada daftar kebutuhan barang saat ini.</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

{{-- ─── ABOUT ─── --}}
<section class="about-section">
    <div class="container about-grid">
        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span> Kenali lebih dekat</div>
            <h2>Tentang {{ $panti->nama }}</h2>
            <p style="font-size:15px;line-height:1.8">{{ $panti->deskripsi }}</p>
            <div class="about-tagline">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                Tempat bertumbuh, belajar, dan bermimpi.
            </div>
        </div>
        <div>
            <p style="font-size:15px;line-height:1.85">{{ $panti->nama }} di {{ $panti->kota }} menjadi rumah bagi {{ $panti->jumlah_anak }} anak. Di sini, perhatian sehari-hari dan kebersamaan membantu anak-anak tumbuh dengan rasa aman dan harapan.</p>
            <p style="font-size:15px;line-height:1.85">Melalui pemenuhan nutrisi, pendampingan belajar, serta kegiatan kreatif bersama pengasuh dan relawan, panti berupaya memberi setiap anak kesempatan untuk mengembangkan potensi. Dukungan kamu membantu menjaga kebutuhan dasar mereka tetap terpenuhi.</p>
        </div>
    </div>
</section>

{{-- ─── ACTIVITIES + LOCATION ─── --}}
<section class="activities-location-section">
    <div class="container activities-location-grid">
        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span> Ikuti perjalanan kebaikan</div>
            <h2>Perkembangan Terbaru</h2>
            @if($panti->activities->isNotEmpty())
            <div class="activity-timeline">
                @foreach($panti->activities as $activity)
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div>
                        <div class="timeline-date">{{ optional($activity->tanggal)->format('d M Y') }}</div>
                        <div class="timeline-title">{{ $activity->judul }}</div>
                        <p class="timeline-desc">{{ \Illuminate\Support\Str::limit($activity->deskripsi, 120) }}</p>
                        @if($activity->foto)
                            <img class="timeline-photo" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($activity->foto) }}" alt="Foto kegiatan {{ $activity->judul }}" loading="lazy">
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p style="color:var(--muted)">Belum ada kegiatan terbaru.</p>
            @endif
        </div>

        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span> Dekat dengan kepedulian</div>
            <h2>Lokasi Panti</h2>
            <div class="location-card">
                <div class="location-map">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div class="location-info">
                    <h4>{{ $panti->kota }}</h4>
                    <p>Lokasi ditampilkan pada tingkat kota. Alamat lengkap tidak dicantumkan pada halaman ini.</p>
                    <a class="btn btn-outline btn-sm" href="https://maps.google.com/search/{{ urlencode($panti->kota . ' ' . $panti->nama) }}" target="_blank" rel="noopener noreferrer">
                        Lihat di Google Maps
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.querySelector('[data-share-title]')?.addEventListener('click', async (event) => {
    const button = event.currentTarget;
    const shareData = { title: button.dataset.shareTitle, url: window.location.href };

    if (navigator.share) {
        try {
            await navigator.share(shareData);
            return;
        } catch (error) {
            if (error.name === 'AbortError') return;
        }
    }

    try {
        await navigator.clipboard.writeText(shareData.url);
        alert('Tautan panti berhasil disalin.');
    } catch (error) {
        window.prompt('Salin tautan panti ini:', shareData.url);
    }
});

document.querySelectorAll('[data-dialog-open]').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.dialogOpen)?.showModal();
    });
});

document.querySelectorAll('[data-dialog-close]').forEach((button) => {
    button.addEventListener('click', () => button.closest('dialog')?.close());
});

document.querySelectorAll('.donation-dialog').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
});

const goodsForm = document.getElementById('goods-donation-form');
if (goodsForm) {
    const steps = [...goodsForm.querySelectorAll('[data-goods-step]')];
    const progress = [...document.querySelectorAll('[data-goods-progress]')];
    const captions = ['Informasi donatur', 'Pilih barang yang ingin diberikan', 'Konfirmasi pengajuan'];
    const caption = document.querySelector('[data-goods-caption]');
    const needSelect = document.getElementById('goods-need-select');
    const quantity = document.getElementById('goods-quantity');
    const quantityHint = document.getElementById('goods-quantity-hint');
    let activeStep = 0;

    const showStep = (step) => {
        activeStep = step;
        steps.forEach((panel, index) => { panel.hidden = index !== step; });
        progress.forEach((bar, index) => bar.classList.toggle('active', index <= step));
        if (caption) caption.textContent = captions[step];

        if (step === 2) {
            const selectedNeed = needSelect.selectedOptions[0];
            goodsForm.querySelector('[data-goods-review="nama"]').textContent = goodsForm.elements.nama.value;
            goodsForm.querySelector('[data-goods-review="telepon"]').textContent = goodsForm.elements.telepon.value;
            goodsForm.querySelector('[data-goods-review="kebutuhan"]').textContent = selectedNeed.textContent.trim();
            goodsForm.querySelector('[data-goods-review="jumlah"]').textContent = quantity.value;
        }
    };

    document.querySelector('[data-dialog-open="goods-donation-dialog"]')?.addEventListener('click', () => showStep(0));
    goodsForm.querySelectorAll('[data-goods-next]').forEach((button) => {
        button.addEventListener('click', () => {
            for (const field of steps[activeStep].querySelectorAll('input, select, textarea')) {
                if (!field.reportValidity()) return;
            }
            showStep(Math.min(activeStep + 1, steps.length - 1));
        });
    });
    goodsForm.querySelectorAll('[data-goods-back]').forEach((button) => {
        button.addEventListener('click', () => showStep(Math.max(activeStep - 1, 0)));
    });
    needSelect.addEventListener('change', () => {
        const remaining = Number(needSelect.selectedOptions[0].dataset.quantity || 0);
        quantity.max = remaining || '';
        quantityHint.textContent = remaining ? `${remaining} unit dibutuhkan.` : 'Pilih kebutuhan untuk melihat jumlah yang diperlukan.';
    });
    needSelect.dispatchEvent(new Event('change'));
}
</script>
@endpush
@endsection
