<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIPKAL - Vessel Traffic Service Dumai</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; background: #0a1628; color: white; overflow-x: hidden; }

        /* === ANIMATED BACKGROUND === */
        .hero { position: relative; min-height: 100vh; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .hero-bg { position: absolute; inset: 0; background: linear-gradient(135deg, #0a1628 0%, #0d3b66 30%, #1a5276 60%, #0d3b66 100%); z-index: 0; }
        .hero-bg::before { content: ''; position: absolute; inset: 0; background: url('{{ asset("images/VTSDumai.jpeg") }}') center/cover no-repeat; opacity: 0.08; }

        /* Stars */
        .stars { position: absolute; inset: 0; z-index: 1; overflow: hidden; }
        .star { position: absolute; width: 2px; height: 2px; background: white; border-radius: 50%; animation: twinkle var(--duration) ease-in-out infinite; }
        @keyframes twinkle { 0%,100%{opacity:0.2} 50%{opacity:1} }

        /* Wave Animation */
        .waves { position: absolute; bottom: 0; left: 0; right: 0; height: 200px; z-index: 2; }
        .wave { position: absolute; bottom: 0; width: 200%; height: 100%; background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%231a5276' fill-opacity='0.3' d='M0,160L48,176C96,192,192,224,288,218.7C384,213,480,171,576,149.3C672,128,768,128,864,149.3C960,171,1056,213,1152,224C1248,235,1344,213,1392,202.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") repeat-x; animation: wave 8s linear infinite; }
        .wave:nth-child(2) { bottom: -30px; opacity: 0.5; background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%233b82f6' fill-opacity='0.2' d='M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,213.3C672,224,768,224,864,213.3C960,203,1056,181,1152,170.7C1248,160,1344,160,1392,160L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") repeat-x; animation: wave 12s linear infinite reverse; }
        .wave:nth-child(3) { bottom: -60px; opacity: 0.3; background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%234299e5' fill-opacity='0.15' d='M0,96L48,122.7C96,149,192,203,288,213.3C384,224,480,192,576,176C672,160,768,160,864,176C960,192,1056,224,1152,213.3C1248,203,1344,149,1392,122.7L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") repeat-x; animation: wave 15s linear infinite; }
        @keyframes wave { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }

        /* Ship Silhouette */
        .ship-container { position: absolute; right: 8%; bottom: 25%; z-index: 3; animation: shipFloat 4s ease-in-out infinite; }
        .ship-container svg { width: 180px; height: auto; opacity: 0.5; }
        @keyframes shipFloat { 0%,100%{transform:translateY(0) rotate(-1deg)} 50%{transform:translateY(-20px) rotate(1deg)} }

        .hero-content { position: relative; z-index: 5; text-align: center; max-width: 900px; padding: 2rem; animation: fadeUp 1s ease-out; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(40px)} to{opacity:1;transform:translateY(0)} }

        .logo-group { display: flex; justify-content: center; align-items: center; gap: 24px; margin-bottom: 2rem; }
        .logo-group img { height: 80px; width: auto; object-fit: contain; filter: drop-shadow(0 4px 12px rgba(0,0,0,0.3)); transition: transform 0.3s; }
        .logo-group img:hover { transform: scale(1.1); }
        .logo-divider { width: 2px; height: 60px; background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.3), transparent); }

        .hero-title { font-size: clamp(2.5rem, 6vw, 5rem); font-weight: 800; letter-spacing: 4px; background: linear-gradient(135deg, #60a5fa, #a78bfa, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: none; margin-bottom: 0.5rem; animation: gradientShift 4s ease infinite; background-size: 200% 200%; }
        @keyframes gradientShift { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }

        .hero-subtitle { font-size: clamp(1rem, 2vw, 1.4rem); color: rgba(255,255,255,0.7); margin-bottom: 0.5rem; letter-spacing: 6px; font-weight: 300; }
        .hero-desc { font-size: clamp(0.9rem, 1.5vw, 1.1rem); color: rgba(255,255,255,0.5); margin-bottom: 2.5rem; line-height: 1.7; max-width: 600px; margin-left: auto; margin-right: auto; }

        .hero-cta { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }
        .btn-landing { display: inline-flex; align-items: center; gap: 10px; padding: 1rem 2.5rem; border-radius: 50px; font-size: 1rem; font-weight: 600; text-decoration: none; transition: all 0.3s; border: none; cursor: pointer; }
        .btn-primary-landing { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; box-shadow: 0 8px 32px rgba(59,130,246,0.3); }
        .btn-primary-landing:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(59,130,246,0.5); }
        .btn-outline-landing { background: transparent; color: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.3); backdrop-filter: blur(10px); }
        .btn-outline-landing:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.6); transform: translateY(-3px); }

        .btn-pulse { animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{box-shadow:0 8px 32px rgba(59,130,246,0.3)} 50%{box-shadow:0 8px 48px rgba(59,130,246,0.6)} }

        /* Scroll Indicator */
        .scroll-indicator { position: absolute; bottom: 220px; left: 50%; transform: translateX(-50%); z-index: 5; display: flex; flex-direction: column; align-items: center; gap: 8px; color: rgba(255,255,255,0.4); font-size: 0.75rem; letter-spacing: 2px; animation: bounce 2s infinite; }
        .scroll-indicator .mouse { width: 24px; height: 38px; border: 2px solid rgba(255,255,255,0.4); border-radius: 12px; position: relative; }
        .scroll-indicator .mouse::after { content: ''; position: absolute; top: 6px; left: 50%; transform: translateX(-50%); width: 3px; height: 8px; background: rgba(255,255,255,0.6); border-radius: 2px; animation: scrollDot 1.5s ease-in-out infinite; }
        @keyframes scrollDot { 0%{opacity:1;transform:translateX(-50%) translateY(0)} 100%{opacity:0;transform:translateX(-50%) translateY(12px)} }
        @keyframes bounce { 0%,100%{transform:translateX(-50%) translateY(0)} 50%{transform:translateX(-50%) translateY(8px)} }

        /* === STATS SECTION === */
        .stats-section { position: relative; z-index: 5; padding: 6rem 2rem; background: linear-gradient(180deg, #0a1628 0%, #0d1f3c 100%); }
        .stats-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; }

        .stat-card-landing { background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02)); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px; padding: 2rem; text-align: center; backdrop-filter: blur(10px); transition: all 0.4s; position: relative; overflow: hidden; }
        .stat-card-landing::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, transparent, #3b82f6, transparent); opacity: 0; transition: opacity 0.4s; }
        .stat-card-landing:hover::before { opacity: 1; }
        .stat-card-landing:hover { transform: translateY(-8px); box-shadow: 0 20px 60px rgba(0,0,0,0.3); border-color: rgba(59,130,246,0.2); }
        .stat-icon-landing { font-size: 2.5rem; margin-bottom: 1rem; display: block; }
        .stat-value-landing { font-size: 2.8rem; font-weight: 800; background: linear-gradient(135deg, #60a5fa, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; line-height: 1.2; }
        .stat-label-landing { font-size: 0.9rem; color: rgba(255,255,255,0.6); margin-top: 0.5rem; font-weight: 500; letter-spacing: 1px; }

        /* === CHARTS SECTION === */
        .charts-section { position: relative; z-index: 5; padding: 4rem 2rem 6rem; background: #0d1f3c; }
        .section-title { text-align: center; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; }
        .section-subtitle { text-align: center; color: rgba(255,255,255,0.5); font-size: 1rem; margin-bottom: 3rem; }
        .charts-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .chart-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px; padding: 1.5rem; }
        .chart-card h4 { font-size: 0.9rem; color: rgba(255,255,255,0.6); margin-bottom: 1rem; letter-spacing: 1px; }

        /* === FEATURES === */
        .features-section { padding: 6rem 2rem; background: linear-gradient(180deg, #0d1f3c, #0a1628); }
        .features-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; }
        .feature-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); border-radius: 16px; padding: 2rem; text-align: center; transition: all 0.3s; }
        .feature-card:hover { transform: translateY(-5px); background: rgba(255,255,255,0.06); }
        .feature-icon { font-size: 3rem; margin-bottom: 1rem; }
        .feature-card h4 { font-size: 1.1rem; margin-bottom: 0.5rem; }
        .feature-card p { font-size: 0.85rem; color: rgba(255,255,255,0.5); line-height: 1.6; }

        /* === FOOTER === */
        .footer { padding: 2rem; text-align: center; background: #060e1a; color: rgba(255,255,255,0.3); font-size: 0.8rem; border-top: 1px solid rgba(255,255,255,0.05); }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .charts-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .ship-container { opacity: 0.2; }
            .hero-title { font-size: 2rem; }
            .logo-group img { height: 50px; }
        }

        /* === ANIMATED COUNTER === */
        .scroll-fade { opacity: 0; transform: translateY(30px); transition: all 0.8s ease-out; }
        .scroll-fade.visible { opacity: 1; transform: translateY(0); }

        /* === GLOW ORB === */
        .glow-orb { position: absolute; width: 600px; height: 600px; border-radius: 50%; background: radial-gradient(circle, rgba(59,130,246,0.08), transparent 70%); pointer-events: none; z-index: 1; }
        .glow-orb:nth-child(1) { top: -200px; right: -200px; animation: orbFloat 12s ease-in-out infinite; }
        .glow-orb:nth-child(2) { bottom: -300px; left: -200px; animation: orbFloat 15s ease-in-out infinite reverse; }
        @keyframes orbFloat { 0%,100%{transform:translate(0,0) scale(1)} 33%{transform:translate(30px,-30px) scale(1.05)} 66%{transform:translate(-20px,20px) scale(0.95)} }
    </style>
</head>
<body>
    <!-- HERO -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="glow-orb"></div>
        <div class="glow-orb"></div>
        <div class="stars" id="stars"></div>

        <div class="waves">
            <div class="wave"></div>
            <div class="wave"></div>
            <div class="wave"></div>
        </div>

        <div class="ship-container">
            <svg viewBox="0 0 200 100" fill="rgba(255,255,255,0.08)">
                <path d="M20 80 L40 40 L100 30 L160 40 L180 80 Z"/>
                <rect x="85" y="10" width="30" height="20" rx="3"/>
                <line x1="100" y1="5" x2="100" y2="30" stroke="rgba(255,255,255,0.05)" stroke-width="2"/>
                <line x1="40" y1="40" x2="30" y2="80" stroke="rgba(255,255,255,0.05)" stroke-width="2"/>
                <line x1="160" y1="40" x2="180" y2="80" stroke="rgba(255,255,255,0.05)" stroke-width="2"/>
                <circle cx="50" cy="50" r="3" fill="rgba(255,255,255,0.05)"/>
                <circle cx="150" cy="50" r="3" fill="rgba(255,255,255,0.05)"/>
                <rect x="95" y="30" width="20" height="10" rx="2" fill="rgba(255,255,255,0.03)"/>
            </svg>
        </div>

        <div class="hero-content">
            <div class="logo-group">
                <img src="{{ asset('images/Kala NAVIGASI.png') }}" alt="Kala Navigasi">
                <div class="logo-divider"></div>
                <img src="{{ asset('images/Logo Perhubungan.png') }}" alt="Logo Perhubungan">
            </div>
            <div class="hero-subtitle">VESSEL TRAFFIC SERVICE DUMAI</div>
            <h1 class="hero-title">SIPKAL</h1>
            <div class="hero-desc">
    Sistem Informasi Pencatatan Data Kapal Masuk dan Keluar VTS Dumai<br>
    Memudahkan pencatatan, pengelolaan, dan pelaporan data aktivitas kapal.
</div>
            <div class="hero-cta">
                <a href="{{ route('login') }}" class="btn-landing btn-primary-landing btn-pulse">
                    <span><i class="fas fa-ship"></i></span> Masuk ke Dashboard
                </a>
                <a href="#stats" class="btn-landing btn-outline-landing">
                    Lihat Statistik <i class="fas fa-arrow-down"></i>
                </a>
            </div>
        </div>

        
    </section>

    <!-- STATS -->
    <section class="stats-section" id="stats">
        <div style="max-width:1200px;margin:0 auto 3rem;text-align:center;">
<h2 class="section-title">
<i class="fas fa-chart-line" style="margin-right:10px;"></i>
Statistik aktivitas Kapal VTS Dumai
</h2>
<p class="section-subtitle">
Visualisasi data aktivitas kapal berdasarkan informasi yang tersimpan dalam SIPKAL
</p>
        </div>
        <div class="stats-grid">
            <div class="stat-card-landing scroll-fade">
                <span class="stat-icon-landing"><i class="fas fa-ship"></i></span>
                <div class="stat-value-landing" data-count="{{ $totalKapal }}">0</div>
                <div class="stat-label-landing"><i class="fas fa-ship" style="margin-right:4px;opacity:0.5;"></i> Total Kapal Terdaftar</div>
            </div>
            <div class="stat-card-landing scroll-fade">
                <span class="stat-icon-landing"><i class="fas fa-arrows-spin"></i></span>
                <div class="stat-value-landing" data-count="{{ $totalPergerakan }}">0</div>
                <div class="stat-label-landing">Total aktivitas</div>
            </div>
            <div class="stat-card-landing scroll-fade">
                <span class="stat-icon-landing"><i class="fas fa-circle-check"></i></span>
                <div class="stat-value-landing" data-count="{{ $totalMasuk }}">0</div>
                <div class="stat-label-landing">Kapal Masuk (IN)</div>
            </div>
            <div class="stat-card-landing scroll-fade">
                <span class="stat-icon-landing"><i class="fas fa-arrow-right-from-bracket"></i></span>
                <div class="stat-value-landing" data-count="{{ $totalKeluar }}">0</div>
                <div class="stat-label-landing">Kapal Keluar (OUT)</div>
            </div>
            <div class="stat-card-landing scroll-fade">
                <span class="stat-icon-landing"><i class="fas fa-calendar-day"></i></span>
                <div class="stat-value-landing" data-count="{{ $hariIni }}">0</div>
                <div class="stat-label-landing">aktivitas Hari Ini</div>
            </div>
            <div class="stat-card-landing scroll-fade">
                <span class="stat-icon-landing"><i class="fas fa-calendar-alt"></i></span>
                <div class="stat-value-landing" data-count="{{ $bulanIni }}">0</div>
                <div class="stat-label-landing">aktivitas Bulan Ini</div>
            </div>
        </div>
    </section>

    <!-- CHARTS -->
    <section class="charts-section">
        <div style="max-width:1200px;margin:0 auto;">
            <h2 class="section-title"><i class="fas fa-chart-pie" style="margin-right:10px;"></i> Distribusi Data</h2>
            <p class="section-subtitle">Visualisasi tipe kapal dan status aktivitas</p>
            <div class="charts-grid">
                <div class="chart-card scroll-fade">
                    <h4><i class="fas fa-ship" style="margin-right:6px;"></i> Jenis Kapal</h4>
                    <canvas id="jenisChart" height="200"></canvas>
                </div>
                <div class="chart-card scroll-fade">
                    <h4><i class="fas fa-arrows-rotate" style="margin-right:6px;"></i> Status aktivitas</h4>
                    <canvas id="statusChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features-section">
        <div style="max-width:1200px;margin:0 auto;">
            <h2 class="section-title"><i class="fas fa-bolt" style="margin-right:10px;"></i> Fitur Unggulan</h2>
            <p class="section-subtitle">Sistem terintegrasi untuk operasional VTS Dumai</p>
            <div class="features-grid">
                <div class="feature-card scroll-fade">
                    <div class="feature-icon"><i class="fas fa-ship"></i></div>
                    <h4>Master Data Kapal</h4>
                    <p>Kelola data kapal dengan validasi unik Callsign & MMSI, lengkap dengan identitas dan spesifikasi.</p>
                </div>
                <div class="feature-card scroll-fade">
                    <div class="feature-icon"><i class="fas fa-pen-to-square"></i></div>
                    <h4>Input aktivitas Dinamis</h4>
                    <p>Form cerdas yang menyesuaikan field berdasarkan jenis kapal. Lengkap dengan pencarian kapal instan.</p>
                </div>
                <div class="feature-card scroll-fade">
                    <div class="feature-icon"><i class="fas fa-file-pdf"></i></div>
                    <h4>Laporan PDF Formulir A-2</h4>
                    <p>Cetak laporan harian/bulanan sesuai format standar VTS. Siap arsip dan distribusi.</p>
                </div>
                <div class="feature-card scroll-fade">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h4>Dashboard & Grafik</h4>
                    <p>
Pantau lalu lintas kapal melalui dashboard dan grafik interaktif berbasis Chart.js.
</p>
                </div>
                <div class="feature-card scroll-fade">
                    <div class="feature-icon"><i class="fas fa-magnifying-glass"></i></div>
                    <h4>Pencarian Riwayat</h4>
                    <p>
Menelusuri data aktivitas kapal berdasarkan nama kapal, tanggal, maupun status pergerakan.
</p>
                </div>
                <div class="feature-card scroll-fade">
                    <div class="feature-icon"><i class="fas fa-users-gear"></i></div>
                    <h4>Manajemen Pengguna</h4>
                   <p>
Mengelola hak akses pengguna berdasarkan peran Admin dan Operator melalui sistem autentikasi yang aman.
</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p style="margin-bottom:0.5rem;">&copy; {{ date('Y') }} SIPKAL — Vessel Traffic Service Dumai</p>
        <p style="font-size:0.75rem;">Direktorat Jenderal Perhubungan Laut | Kementerian Perhubungan Republik Indonesia</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        // === STARS ===
        (function createStars() {
            const container = document.getElementById('stars');
            for (let i = 0; i < 100; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 60 + '%';
                star.style.setProperty('--duration', (3 + Math.random() * 5) + 's');
                star.style.animationDelay = Math.random() * 5 + 's';
                star.style.width = star.style.height = (1 + Math.random() * 2) + 'px';
                container.appendChild(star);
            }
        })();

        // === SCROLL FADE ===
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.scroll-fade').forEach(el => observer.observe(el));

        // === COUNTER ANIMATION ===
        function animateCounters() {
            document.querySelectorAll('[data-count]').forEach(el => {
                const target = parseInt(el.getAttribute('data-count'));
                const duration = 2000;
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

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    counterObserver.disconnect();
                }
            });
        }, { threshold: 0.3 });
        const firstStat = document.querySelector('[data-count]');
        if (firstStat) counterObserver.observe(firstStat.closest('.stats-section'));

        // === CHARTS ===
        const jenisData = @json($jenisStat);
        new Chart(document.getElementById('jenisChart'), {
            type: 'doughnut',
            data: {
                labels: jenisData.map(d => d.jenis_kapal),
                datasets: [{
                    data: jenisData.map(d => d.total),
                    backgroundColor: ['#3b82f6','#8b5cf6','#06b6d4','#10b981','#f59e0b','#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'right', labels: { color: 'rgba(255,255,255,0.7)', font: { size: 11 } } }
                },
                animation: { animateRotate: true, duration: 1500 }
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'bar',
            data: {
                labels: ['Masuk (IN)', 'Keluar (OUT)'],
                datasets: [{
                    label: 'Jumlah Kapal',
                    data: [{{ $totalMasuk }}, {{ $totalKeluar }}],
                    backgroundColor: ['rgba(16,185,129,0.6)', 'rgba(59,130,246,0.6)'],
                    borderColor: ['#10b981', '#3b82f6'],
                    borderWidth: 2,
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, color: 'rgba(255,255,255,0.5)' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    x: { ticks: { color: 'rgba(255,255,255,0.7)' } }
                },
                animation: { duration: 1500 }
            }
        });
    </script>
</body>
</html>

