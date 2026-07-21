@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
    <div class="grid-4" style="margin-bottom:1.5rem;">
        <div class="stat-card fade-in stagger-1">
            <span class="stat-icon"><i class="fas fa-ship"></i></span>
            <div class="stat-value" data-count="{{ $totalHariIni }}">0</div>
            <div class="stat-label">Total aktivitas Hari Ini</div>
        </div>
        <div class="stat-card fade-in stagger-2">
            <span class="stat-icon"><i class="fas fa-circle-check"></i></span>
            <div class="stat-value" data-count="{{ $masukHariIni }}">0</div>
            <div class="stat-label">Kapal Masuk (IN)</div>
        </div>
        <div class="stat-card fade-in stagger-3">
            <span class="stat-icon"><i class="fas fa-arrow-right-from-bracket"></i></span>
            <div class="stat-value" data-count="{{ $keluarHariIni }}">0</div>
            <div class="stat-label">Kapal Keluar (OUT)</div>
        </div>
        <div class="stat-card fade-in stagger-4">
            <span class="stat-icon"><i class="fas fa-database"></i></span>
            <div class="stat-value" data-count="{{ $totalKapal }}">0</div>
            <div class="stat-label">Total Data Kapal</div>
        </div>
    </div>

    <div class="grid-2" style="margin-bottom:1.25rem;">
        <div class="card slide-up">
            <h3 style="font-size:0.9rem;color:#1e293b;margin-bottom:1rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-chart-line"></i> Grafik aktivitas 7 Hari Terakhir
            </h3>
            <canvas id="chartPergerakan" height="180"></canvas>
        </div>
        <div class="card slide-up">
            <h3 style="font-size:0.9rem;color:#1e293b;margin-bottom:1rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-chart-pie"></i> Distribusi Status aktivitas
            </h3>
            <canvas id="chartDistribusi" height="180"></canvas>
        </div>
    </div>

    <div class="card slide-up">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
            <div>
                <h3 style="font-size:0.9rem;color:#1e293b;margin-bottom:0.25rem;">Selamat Datang, {{ Auth::user()->nama_lengkap }}</h3>
                <p style="color:#64748b;font-size:0.82rem;">
                    Anda login sebagai <strong>{{ ucfirst(Auth::user()->role) }}</strong> — 
                    @if(Auth::user()->isAdmin())
                        Anda memiliki akses penuh ke seluruh fitur.
                    @else
                        Anda dapat mencatat pergerakan dan mengelola data kapal.
                    @endif
                </p>
            </div>
            <div style="display:flex;gap:12px;align-items:center;">
                <img src="{{ asset('images/VTSDumai.jpeg') }}" alt="VTS Dumai" style="height:64px;border-radius:8px;object-fit:cover;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                <img src="{{ asset('images/kantor_navigasi.jpeg') }}" alt="Kantor Navigasi" style="height:64px;border-radius:8px;object-fit:cover;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
            </div>
        </div>
        <div style="margin-top:1rem;display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('pergerakan.create') }}" class="btn btn-primary"><i class="fas fa-circle-plus"></i> Input Pergerakan Baru</a>
            <a href="{{ route('kapal.index') }}" class="btn btn-outline"><i class="fas fa-ship"></i> Data Kapal</a>
            <a href="{{ route('laporan.index') }}" class="btn btn-outline"><i class="fas fa-file-pdf"></i> Cetak Laporan</a>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    // === COUNTER ANIMATION ===
    function animateCounters() {
        document.querySelectorAll('[data-count]').forEach(el => {
            const target = parseInt(el.getAttribute('data-count'));
            if (target === 0) { el.textContent = '0'; return; }
            const duration = 1500;
            const start = performance.now();
            function update(now) {
                const elapsed = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(eased * target);
                if (progress < 1) requestAnimationFrame(update);
            }
            requestAnimationFrame(update);
        });
    }
    animateCounters();

    // === CHART: Pergerakan 7 Hari ===
    const chartData = @json($chartData);
    const labels = chartData.map(d => {
        const date = new Date(d.tanggal + 'T00:00:00');
        return date.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' });
    });
    const masuk = chartData.map(d => parseInt(d.masuk) || 0);
    const keluar = chartData.map(d => parseInt(d.keluar) || 0);

    Chart.register(ChartDataLabels);
    new Chart(document.getElementById('chartPergerakan'), {
       type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Kapal Masuk (IN)',
                    data: masuk,
                    borderColor: '#16a34a',
                    backgroundColor: 'rgba(22, 163, 74, 0.07)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#16a34a',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    borderWidth: 2,
                },
                {
                    label: 'Kapal Keluar (OUT)',
                    data: keluar,
                    borderColor: '#0d3b66',
                    backgroundColor: 'rgba(13, 59, 102, 0.07)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#0d3b66',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    borderWidth: 2,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top', labels: { boxWidth: 12, padding: 12 } } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, color: '#94a3b8' }, grid: { color: 'rgba(0,0,0,0.04)' } },
                x: { ticks: { color: '#94a3b8' }, grid: { display: false } }
            },
            animation: {
    duration: 2500,
    delay(ctx) {
        return ctx.dataIndex * 200;
    }
}
        }
    });
    

    // === CHART: Distribusi ===
    new Chart(document.getElementById('chartDistribusi'), {
        type: 'doughnut',
        data: {
            labels: ['Kapal Masuk (IN)', 'Kapal Keluar (OUT)'],
            datasets: [{
                data: [{{ $masukHariIni }}, {{ $keluarHariIni }}],
                backgroundColor: ['rgba(22,163,74,0.8)', 'rgba(13,59,102,0.8)'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12 } }
            },
            animation: { animateRotate: true, duration: 1200 }
        }
    });
</script>
@endpush
