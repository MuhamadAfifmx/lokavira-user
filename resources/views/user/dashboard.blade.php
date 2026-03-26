@extends('layouts.user')

@section('content')
<div class="container-fluid py-4 px-md-5">
    {{-- HERO --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card hero-card text-white">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h6 class="text-warning fw-bold mb-3" style="letter-spacing: 2px;">OVERVIEW ANALYTICS</h6>
                            <h1 class="hero-title mb-4">Pantau performa konten <br> <span class="text-warning">{{ Auth::user()->business_name }}</span></h1>
                            
                            {{-- Link ke Grafik Konten --}}
                            <a href="{{ route('user.posts.index') }}" class="btn btn-insight-solid shadow-sm text-decoration-none">
                                <i class="bi bi-graph-up-arrow me-2"></i> Insight Performa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="row g-4 mb-5">
        {{-- Card 1: Paket --}}
        <div class="col-md-3">
            <div class="card card-stat shadow-sm h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="stat-icon-wrapper"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <span class="stat-label">Paket</span>
                        <div class="stat-value">{{ Auth::user()->package->name ?? 'Regular' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Masa Aktif --}}
        <div class="col-md-3">
            <div class="card card-stat shadow-sm h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="stat-icon-wrapper"><i class="bi bi-calendar3"></i></div>
                    <div>
                        <span class="stat-label">Masa Aktif</span>
                        <div class="stat-value">{{ Auth::user()->expires_at ? Auth::user()->expires_at->format('d M Y') : 'Active' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Produksi --}}
        <div class="col-md-3">
            <div class="card card-stat shadow-sm h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="stat-icon-wrapper"><i class="bi bi-stack"></i></div>
                    <div>
                        <span class="stat-label">Produksi</span>
                        <div class="stat-value">{{ Auth::user()->posts->count() }} <small class="fw-normal text-muted" style="font-size: 12px;">Konten</small></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 4: WA Perpanjang (Template Otomatis) --}}
        <div class="col-md-3">
            @php
                $pesanWA = "Halo LokaVira, saya " . Auth::user()->representative_name . 
                           " dari " . Auth::user()->business_name . 
                           " ingin memperpanjang/mengganti paket.";
                $urlWA = "https://wa.me/628138808690?text=" . urlencode($pesanWA);
            @endphp
            
            <a href="{{ $urlWA }}" target="_blank" class="text-decoration-none">
                <div class="card card-wa shadow-sm h-100">
                    <div class="card-body p-3 d-flex align-items-center gap-3">
                        <div class="wa-icon-pulse"><i class="bi bi-whatsapp"></i></div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 14px;">Perpanjang</h6>
                            <span class="text-muted small">Klik Chat Admin</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection