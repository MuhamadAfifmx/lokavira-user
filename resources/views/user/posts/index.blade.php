@extends('layouts.user')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root { 
        --teal-primary: #0089a1; 
        --color-tiktok: #000000;
        --color-instagram: #C13584; 
        --color-youtube: #FF0000;   
    }
    .btn-white { background: white; border: 1px solid #eee; }
    .metric-card {
        padding: 10px; background: #f8fafc; border-radius: 12px; cursor: pointer;
        display: flex; align-items: center; gap: 8px; transition: all 0.2s;
        border: 2px solid transparent; font-weight: 700; color: #64748b;
    }
    .metric-card:hover { background: #fff; border-color: #eee; }
    .active-metric { background: #fff !important; border-color: var(--teal-primary) !important; color: var(--teal-primary) !important; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    .legend-item { font-size: 11px; font-weight: 700; color: #64748b; display: flex; align-items: center; gap: 6px; }
    .legend-dot { width: 8px; height: 8px; border-radius: 50%; }
    .admin-card { background: #ffffff; border-radius: 20px; }
    canvas { cursor: crosshair; }
</style>

<div class="header-content mb-4" data-aos="fade-down">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="hero-title" style="font-size: 1.8rem; font-weight: 800;">Content <span style="color: var(--teal-primary);">Intelligence</span></h1>
            <p class="text-muted small fw-bold mb-0">Monitor Real-time Performance & Engagement {{ Auth::user()->business_name }}</p>
        </div>
        
        <div class="d-flex gap-2 flex-wrap">
            <div class="dropdown">
                <button class="btn btn-white shadow-sm fw-bold dropdown-toggle" type="button" data-bs-toggle="dropdown" style="border-radius: 10px; border: 1px solid #eee;">
                    <i class="bi bi-layers-fill me-2 text-teal-primary"></i> <span id="selected-platform-label">Semua Platform</span>
                </button>
                <ul class="dropdown-menu border-0 shadow-lg" style="border-radius: 12px;">
                    <li><a class="dropdown-item fw-bold" href="javascript:void(0)" onclick="filterByPlatform('all')">Semua Platform</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterByPlatform('tiktok')">TikTok</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterByPlatform('instagram')">Instagram</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="filterByPlatform('youtube')">YouTube</a></li>
                </ul>
            </div>

            <div class="dropdown">
                <button class="btn btn-white shadow-sm fw-bold dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" style="border-radius: 10px; border: 1px solid #eee;">
                    <i class="bi bi-calendar-check me-2 text-teal-primary"></i> <span id="selected-range-label">7 Hari Terakhir</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-3" style="border-radius: 12px; min-width: 280px;">
                    <li><button class="dropdown-item fw-bold rounded-2 mb-1" onclick="setQuickRange(7)">7 Hari Terakhir</button></li>
                    <li><button class="dropdown-item fw-bold rounded-2 mb-1" onclick="setQuickRange(30)">30 Hari Terakhir</button></li>
                    <li><hr class="dropdown-divider"></li>
                    <li class="px-3 py-2">
                        <label class="small fw-bold text-muted mb-2">CUSTOM RANGE</label>
                        <div class="d-flex flex-column gap-2">
                            <input type="date" id="startDate" onchange="applyCustomDate()" class="form-control form-control-sm border-light shadow-none fw-bold" style="background: #f8fafc;">
                            <input type="date" id="endDate" onchange="applyCustomDate()" class="form-control form-control-sm border-light shadow-none fw-bold" style="background: #f8fafc;">
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="admin-card mb-4 border-0 shadow-sm p-4">
    <div class="row g-4">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-800 text-dark mb-0">Tren Visualisasi <small class="text-muted fw-normal fs-6 ms-2">(Klik titik untuk detail konten)</small></h5>
                <div id="chartLegend" class="d-flex gap-3 flex-wrap justify-content-end"></div>
            </div>
            <div style="height: 400px; position: relative;">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>
        
        <div class="col-md-2 border-start ps-4">
            <label class="small fw-800 text-muted mb-3 d-block text-uppercase" style="letter-spacing: 1px; font-size: 10px;">Metrik</label>
            <div class="d-flex flex-column gap-2">
                <div onclick="updateChartMetric('all')" id="tab-all" class="metric-card active-metric">
                    <i class="bi bi-grid-1x2"></i> <small>All Stats</small>
                </div>
                <div onclick="updateChartMetric('views')" id="tab-views" class="metric-card">
                    <i class="bi bi-eye"></i> <small>Views</small>
                </div>
                <div onclick="updateChartMetric('likes')" id="tab-likes" class="metric-card">
                    <i class="bi bi-heart"></i> <small>Likes</small>
                </div>
                <div onclick="updateChartMetric('comments')" id="tab-comments" class="metric-card">
                    <i class="bi bi-chat-dots"></i> <small>Comments</small>
                </div>
                <div onclick="updateChartMetric('shares')" id="tab-shares" class="metric-card">
                    <i class="bi bi-share"></i> <small>Shares</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="admin-card border-0 shadow-sm overflow-hidden">
    <div class="p-4 border-bottom bg-white d-flex justify-content-between align-items-center">
        <h5 class="fw-800 text-dark mb-0">Riwayat Performa Harian</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="p-3 ps-4 border-0 text-muted small fw-bold">KONTEN</th>
                    <th class="p-3 border-0 text-muted small fw-bold">PLATFORM</th>
                    <th class="p-3 border-0 text-muted small fw-bold">VIEWS</th>
                    <th class="p-3 border-0 text-muted small fw-bold text-center">TGL UPLOAD</th>
                    <th class="p-3 border-0 text-muted small fw-bold text-center pe-4">DETAIL</th>
                </tr>
            </thead>
            <tbody id="postTableBody">
                @foreach($posts as $post)
                <tr class="post-row" data-date="{{ $post->upload_date->format('Y-m-d') }}" data-platform="{{ strtolower($post->platform) }}">
                    <td class="p-3 ps-4 border-0">
                        <div class="d-flex align-items-center">
                            <img src="http://admin.lokavira.test/storage/{{ $post->cover_image }}" style="width: 40px; height: 55px; object-fit: cover; border-radius: 8px;" class="border shadow-sm me-3">
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ Str::limit($post->title, 40) }}</div>
                                <small class="text-muted" style="font-size: 11px;">#{{ $post->id }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="p-3 border-0">
                        <span class="badge" style="background: #f1f5f9; color: #475569; border-radius: 6px; padding: 6px 10px; font-weight: 700; border: 1px solid #e2e8f0;">{{ strtoupper($post->platform) }}</span>
                    </td>
                    <td class="p-3 border-0">
                        <div class="fw-bold text-dark">{{ number_format($post->views) }} <small class="text-muted fw-normal">Views</small></div>
                    </td>
                    <td class="p-3 border-0 text-center text-muted small fw-bold">
                        {{ $post->upload_date->format('d/m/Y') }}
                    </td>
                    <td class="p-3 border-0 text-center pe-4">
                        <button class="btn btn-sm text-primary bg-light border-0" onclick="showDetailFromTable({{ json_encode($post) }}, '{{ Auth::user()->business_name }}')">
                            <i class="bi bi-eye-fill"></i> Lihat Detail
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL DETAIL --}}
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-body p-0 bg-white">
                <div class="row g-0">
                    <div class="col-md-5 d-flex align-items-center justify-content-center bg-light p-4">
                        <img id="detail-cover" src="" class="shadow rounded-4 w-100" style="max-height: 480px; object-fit: contain;">
                    </div>
                    <div class="col-md-7 p-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div>
                                <h4 id="detail-mitra" class="fw-900 text-dark mb-1"></h4>
                                <span id="detail-platform-badge" class="badge text-uppercase mb-2" style="border-radius: 6px; padding: 6px 12px; font-weight: 700; color: white;"></span>
                                <div class="text-muted small fw-bold"><i class="bi bi-calendar3 me-1"></i> <span id="detail-date"></span></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="row g-3 mb-4" id="detail-stats-grid"></div>
                        
                        <div id="detail-extra-container" class="p-3 rounded-4 border bg-white mb-4">
                            <div id="detail-watch-time" class="mb-3 d-none border-bottom pb-2">
                                <small class="text-muted fw-bold d-block mb-1" style="font-size: 10px;">RATA-RATA LAMA MENONTON</small>
                                <span class="fw-800 text-dark fs-5" id="val-watch-time"></span>
                            </div>

                            <div id="demographic-section" class="d-none">
                                <small class="text-muted fw-bold d-block mb-2" style="font-size: 10px;">DEMOGRAFI USIA</small>
                                <div id="detail-age-list" class="d-flex flex-wrap gap-2"></div>
                            </div>
                        </div>

                        <a id="detail-link" href="#" target="_blank" class="btn btn-dark w-100 fw-bold py-3" style="border-radius: 12px;"><i class="bi bi-box-arrow-up-right me-2"></i> Kunjungi Postingan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let myChart;
    const platformColors = { 
        'tiktok': '#000000', 
        'instagram': '#C13584', 
        'youtube': '#FF0000' 
    };
    let currentPlatform = 'all', currentMetric = 'all';

    const postsData = {!! json_encode($posts->map(fn($p) => [
        'id' => $p->id, 
        'views' => (int)$p->views, 
        'likes' => (int)$p->likes,
        'comments' => (int)$p->comments, 
        'shares' => (int)$p->shares,
        'all_sum' => (int)$p->views + (int)$p->likes + (int)$p->comments + (int)$p->shares,
        'upload_date' => $p->upload_date->format('Y-m-d'),
        'date_raw' => \Carbon\Carbon::parse($p->upload_date)->format('Y-m-d'),
        'date' => \Carbon\Carbon::parse($p->upload_date)->format('d/m'),
        'platform' => strtolower($p->platform),
        'cover_image' => $p->cover_image,
        'post_url' => $p->post_url, 
        'title' => $p->title,
        'avg_watch_time' => $p->avg_watch_time,
        'age_demographics' => $p->age_demographics
    ])->sortBy('date_raw')->values()->toArray()) !!};

    function initChart() {
        const ctx = document.getElementById('performanceChart').getContext('2d');
        const legendContainer = document.getElementById('chartLegend');
        legendContainer.innerHTML = '';
        const start = document.getElementById('startDate').value;
        const end = document.getElementById('endDate').value;

        const filteredPosts = postsData.filter(p => {
            const matchPlatform = (currentPlatform === 'all' || p.platform === currentPlatform);
            const matchDate = (!start || p.date_raw >= start) && (!end || p.date_raw <= end);
            return matchPlatform && matchDate;
        });

        const labels = [...new Set(filteredPosts.map(p => p.date))].sort();
        const datasets = [];

        ['tiktok', 'instagram', 'youtube'].forEach(plt => {
            if (currentPlatform === 'all' || currentPlatform === plt) {
                const pltPosts = filteredPosts.filter(p => p.platform === plt);
                if (pltPosts.length > 0) {
                    datasets.push({
                        label: plt.toUpperCase(),
                        data: labels.map(l => { 
                            const p = pltPosts.find(post => post.date === l); 
                            return p ? (currentMetric === 'all' ? p.all_sum : p[currentMetric]) : 0;
                        }),
                        borderColor: platformColors[plt], 
                        backgroundColor: platformColors[plt] + '15', 
                        fill: true, tension: 0.4, pointRadius: 5, pointHoverRadius: 8,
                        borderWidth: 3
                    });
                    addLegendItem(plt.toUpperCase(), platformColors[plt]);
                }
            }
        });

        if (myChart) myChart.destroy();
        myChart = new Chart(ctx, { 
            type: 'line', data: { labels, datasets }, 
            options: { 
                responsive: true, maintainAspectRatio: false, 
                onClick: (e, activeEls) => {
                    if (activeEls.length > 0) {
                        const dataIndex = activeEls[0].index;
                        const datasetIndex = activeEls[0].datasetIndex;
                        const post = filteredPosts.find(p => p.date === labels[dataIndex] && p.platform === datasets[datasetIndex].label.toLowerCase());
                        showDetailFromTable(post, '{{ Auth::user()->business_name }}');
                    }
                },
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => `${context.dataset.label}: ${context.raw.toLocaleString()}`,
                            footer: () => 'Klik titik untuk detail konten'
                        }
                    }
                }, 
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        grid: { color: '#f1f5f9' },
                        suggestedMax: 5, // Memberikan ruang jika data sedikit (0-5)
                        ticks: {
                            precision: 0, // MENGHILANGKAN DESIMAL (0.1, 0.2, dll)
                            font: { weight: 'bold' }
                        }
                    }, 
                    x: { grid: { display: false } } 
                } 
            } 
        });
    }

    function addLegendItem(name, color) {
        const leg = document.createElement('div');
        leg.className = 'legend-item';
        leg.innerHTML = `<span class="legend-dot" style="background:${color}"></span> ${name}`;
        document.getElementById('chartLegend').appendChild(leg);
    }

    function filterByPlatform(plt) { 
        currentPlatform = plt; 
        const lbl = { all: 'Semua Platform', tiktok: 'TikTok', instagram: 'Instagram', youtube: 'YouTube' }; 
        document.getElementById('selected-platform-label').innerText = lbl[plt]; 
        initChart(); 
        applyFilters(); 
    }

    function updateChartMetric(m) { 
        currentMetric = m; 
        document.querySelectorAll('.metric-card').forEach(c => c.classList.remove('active-metric')); 
        document.getElementById('tab-' + m).classList.add('active-metric'); 
        initChart(); 
    }

    function setQuickRange(days) {
        const end = new Date(), start = new Date(); start.setDate(end.getDate() - days);
        document.getElementById('endDate').value = end.toISOString().split('T')[0];
        document.getElementById('startDate').value = start.toISOString().split('T')[0];
        document.getElementById('selected-range-label').innerText = days + ' Hari Terakhir';
        initChart(); applyFilters();
    }

    function applyCustomDate() { 
        if (document.getElementById('startDate').value && document.getElementById('endDate').value) { 
            document.getElementById('selected-range-label').innerText = 'Custom Range'; 
            initChart(); 
            applyFilters(); 
        } 
    }

    function applyFilters() {
        const s = document.getElementById('startDate').value, e = document.getElementById('endDate').value;
        document.querySelectorAll('.post-row').forEach(row => {
            const matchPlt = currentPlatform === 'all' || row.dataset.platform === currentPlatform;
            const matchDate = (!s || row.dataset.date >= s) && (!e || row.dataset.date <= e);
            row.style.display = (matchPlt && matchDate) ? '' : 'none';
        });
    }

    function showDetailFromTable(p, name) {
        if(!p) return;
        const grid = document.getElementById('detail-stats-grid');
        grid.innerHTML = `
            <div class="col-6"><div class="p-3 rounded-4 border bg-light text-center"><small class="text-muted fw-bold">VIEWS</small><h4 class="fw-800 mb-0">${p.views.toLocaleString()}</h4></div></div>
            <div class="col-6"><div class="p-3 rounded-4 border bg-light text-center"><small class="text-muted fw-bold">LIKES</small><h4 class="fw-800 mb-0">${p.likes.toLocaleString()}</h4></div></div>
            <div class="col-6"><div class="p-3 rounded-4 border bg-light text-center"><small class="text-muted fw-bold">COMMENTS</small><h4 class="fw-800 mb-0">${p.comments.toLocaleString()}</h4></div></div>
            <div class="col-6"><div class="p-3 rounded-4 border bg-light text-center"><small class="text-muted fw-bold">SHARES</small><h4 class="fw-800 mb-0">${p.shares.toLocaleString()}</h4></div></div>
        `;
        document.getElementById('detail-cover').src = `http://admin.lokavira.test/storage/${p.cover_image}`;
        document.getElementById('detail-mitra').innerText = name;
        
        const badge = document.getElementById('detail-platform-badge');
        badge.innerText = p.platform.toUpperCase();
        badge.style.background = platformColors[p.platform];

        document.getElementById('detail-date').innerText = new Date(p.upload_date).toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' });
        document.getElementById('detail-link').href = p.post_url;
        
        const watchContainer = document.getElementById('detail-watch-time');
        const demographicSection = document.getElementById('demographic-section');
        const ageList = document.getElementById('detail-age-list');
        
        if (p.platform.toLowerCase() === 'tiktok' && p.avg_watch_time) {
            watchContainer.classList.remove('d-none');
            document.getElementById('val-watch-time').innerText = p.avg_watch_time + ' Detik';
        } else { 
            watchContainer.classList.add('d-none'); 
        }

        ageList.innerHTML = '';
        if ((p.platform.toLowerCase() === 'tiktok' || p.platform.toLowerCase() === 'youtube') && p.age_demographics) {
            demographicSection.classList.remove('d-none');
            Object.entries(p.age_demographics).forEach(([age, val]) => {
                const span = document.createElement('span');
                span.className = 'badge bg-light text-dark border p-2 fw-bold';
                span.innerHTML = `<span class="text-muted small">${age}:</span> ${val}`;
                ageList.appendChild(span);
            });
        } else {
            demographicSection.classList.add('d-none');
        }

        (new bootstrap.Modal(document.getElementById('modalDetail'))).show();
    }

    document.addEventListener('DOMContentLoaded', () => setQuickRange(7));
</script>
@endsection