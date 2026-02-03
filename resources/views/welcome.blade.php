<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Tesuji Konten Marketing') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&display=swap" rel="stylesheet">
        <link href="https://fonts.bunny.net/css?family=spline-sans:400,500,600&display=swap" rel="stylesheet">
        <style>
            :root {
                --blue-900: #0b1b4d;
                --blue-700: #1a3fa6;
                --blue-600: #1f4dd6;
                --blue-200: #c9d7ff;
                --red-600: #d62828;
                --red-500: #e24343;
                --yellow-500: #f7c948;
                --ink-900: #0f172a;
                --ink-700: #2b3348;
                --ink-500: #5b6275;
                --surface: #ffffff;
                --surface-alt: #f4f7ff;
                --border: rgba(15, 23, 42, 0.12);
                --shadow: 0 18px 45px rgba(15, 23, 42, 0.12);
                --radius-lg: 18px;
                --radius-md: 12px;
                --radius-sm: 10px;
                --ease: cubic-bezier(0.2, 0.7, 0.2, 1);
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                font-family: "Spline Sans", system-ui, sans-serif;
                color: var(--ink-900);
                background: radial-gradient(circle at top left, #e8f0ff 0%, #fdf9f5 35%, #fff3df 100%);
                min-height: 100vh;
            }

            body::before {
                content: "";
                position: fixed;
                inset: 0;
                background: linear-gradient(120deg, rgba(31, 77, 214, 0.08), transparent 40%),
                    linear-gradient(210deg, rgba(214, 40, 40, 0.1), transparent 45%),
                    radial-gradient(circle at 80% 20%, rgba(247, 201, 72, 0.15), transparent 38%);
                pointer-events: none;
                z-index: -1;
            }

            h1, h2, h3, h4 {
                font-family: "Space Grotesk", system-ui, sans-serif;
                margin: 0;
            }

            p {
                margin: 0;
                color: var(--ink-500);
                line-height: 1.6;
            }

            a {
                color: inherit;
                text-decoration: none;
            }

            .page {
                max-width: 1240px;
                margin: 0 auto;
                padding: 32px 24px 80px;
            }

            .nav {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 12px 16px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.85);
                box-shadow: var(--shadow);
                backdrop-filter: blur(10px);
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 12px;
                font-weight: 700;
                letter-spacing: 0.3px;
                color: var(--blue-900);
            }

            .brand-mark {
                width: 38px;
                height: 38px;
                border-radius: 14px;
                background: linear-gradient(135deg, var(--blue-600), var(--red-500));
                display: grid;
                place-items: center;
                color: #fff;
                font-weight: 700;
                font-size: 14px;
            }

            .nav-actions {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            .btn {
                border: 0;
                padding: 10px 16px;
                border-radius: 999px;
                font-weight: 600;
                cursor: pointer;
                transition: transform 0.2s var(--ease), box-shadow 0.2s var(--ease);
            }

            .btn-primary {
                background: var(--blue-600);
                color: #fff;
                box-shadow: 0 10px 24px rgba(31, 77, 214, 0.35);
            }

            .btn-secondary {
                background: #fff;
                color: var(--blue-900);
                border: 1px solid rgba(31, 77, 214, 0.2);
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 14px 26px rgba(31, 77, 214, 0.2);
            }

            .hero {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 32px;
                margin-top: 32px;
                align-items: center;
            }

            .hero-card {
                padding: 32px;
                border-radius: var(--radius-lg);
                background: var(--surface);
                box-shadow: var(--shadow);
                position: relative;
                overflow: hidden;
            }

            .hero-card::after {
                content: "";
                position: absolute;
                width: 220px;
                height: 220px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(247, 201, 72, 0.3), transparent 70%);
                top: -80px;
                right: -60px;
            }

            .hero h1 {
                font-size: clamp(2rem, 2.8vw, 3.2rem);
                color: var(--blue-900);
                margin-bottom: 16px;
            }

            .hero p {
                font-size: 1.05rem;
                margin-bottom: 22px;
            }

            .hero-meta {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
            }

            .pill {
                padding: 8px 14px;
                border-radius: 999px;
                background: var(--surface-alt);
                border: 1px solid rgba(31, 77, 214, 0.18);
                font-size: 0.9rem;
                font-weight: 600;
                color: var(--blue-700);
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 18px;
                margin-top: 26px;
            }

            .card {
                background: var(--surface);
                border-radius: var(--radius-md);
                padding: 20px;
                border: 1px solid rgba(15, 23, 42, 0.08);
                box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
                position: relative;
                overflow: hidden;
            }

            .card h3 {
                font-size: 1.05rem;
                margin-bottom: 10px;
                color: var(--ink-700);
            }

            .stat-value {
                font-size: 1.8rem;
                font-weight: 700;
                color: var(--blue-900);
            }

            .stat-note {
                color: var(--ink-500);
                font-size: 0.92rem;
            }

            .section-title {
                margin-top: 42px;
                margin-bottom: 16px;
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 1.4rem;
                color: var(--ink-700);
            }

            .section-title span {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 34px;
                height: 34px;
                border-radius: 12px;
                background: var(--yellow-500);
                color: var(--blue-900);
                font-weight: 700;
            }

            .charts {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 18px;
            }

            .bar-chart {
                display: flex;
                align-items: flex-end;
                gap: 16px;
                height: 180px;
                margin-top: 14px;
            }

            .bar {
                flex: 1;
                background: linear-gradient(180deg, rgba(31, 77, 214, 0.9), rgba(31, 77, 214, 0.35));
                border-radius: 12px 12px 6px 6px;
                height: var(--h);
                position: relative;
                min-width: 40px;
                display: flex;
                align-items: flex-end;
                justify-content: center;
                color: #fff;
                font-weight: 600;
                padding-bottom: 8px;
            }

            .bar::after {
                content: attr(data-label);
                position: absolute;
                bottom: -26px;
                left: 50%;
                transform: translateX(-50%);
                color: var(--ink-500);
                font-size: 0.85rem;
                font-weight: 600;
            }

            .pie {
                width: 180px;
                height: 180px;
                border-radius: 50%;
                background: conic-gradient(
                    var(--blue-600) 0 45%,
                    var(--red-600) 45% 72%,
                    var(--yellow-500) 72% 100%
                );
                margin: 18px auto 10px;
                position: relative;
            }

            .pie::after {
                content: "";
                position: absolute;
                inset: 28px;
                background: #fff;
                border-radius: 50%;
            }

            .legend {
                display: grid;
                gap: 8px;
                font-size: 0.9rem;
            }

            .legend span {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: var(--ink-500);
            }

            .dot {
                width: 10px;
                height: 10px;
                border-radius: 50%;
            }

            .calendar {
                border-radius: var(--radius-md);
                background: var(--surface);
                border: 1px solid rgba(31, 77, 214, 0.1);
                padding: 20px;
            }

            .calendar-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 14px;
            }

            .calendar-toggle {
                display: flex;
                gap: 8px;
            }

            .toggle {
                padding: 6px 12px;
                border-radius: 999px;
                border: 1px solid rgba(31, 77, 214, 0.2);
                background: #fff;
                font-size: 0.85rem;
                font-weight: 600;
                color: var(--ink-700);
            }

            .toggle.active {
                background: var(--blue-600);
                color: #fff;
                border-color: transparent;
            }

            .calendar-grid {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                gap: 10px;
                font-size: 0.85rem;
            }

            .calendar-day {
                padding: 10px;
                border-radius: 12px;
                background: var(--surface-alt);
                min-height: 64px;
                display: flex;
                flex-direction: column;
                gap: 6px;
                border: 1px solid transparent;
            }

            .calendar-day strong {
                color: var(--ink-700);
            }

            .calendar-day .tag {
                font-size: 0.72rem;
                padding: 4px 6px;
                border-radius: 999px;
                background: rgba(31, 77, 214, 0.12);
                color: var(--blue-700);
                font-weight: 600;
                width: max-content;
            }

            .calendar-day.highlight {
                border-color: rgba(214, 40, 40, 0.25);
                background: #fff4f4;
            }

            .status-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
                gap: 12px;
            }

            .status {
                padding: 12px;
                border-radius: 12px;
                border: 1px solid rgba(15, 23, 42, 0.1);
                background: #fff;
                font-size: 0.9rem;
                font-weight: 600;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .status span {
                padding: 4px 8px;
                border-radius: 999px;
                background: rgba(31, 77, 214, 0.1);
                color: var(--blue-700);
                font-size: 0.78rem;
            }

            .chips {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .chip {
                padding: 8px 12px;
                border-radius: 999px;
                background: rgba(31, 77, 214, 0.12);
                color: var(--blue-700);
                font-weight: 600;
                font-size: 0.85rem;
            }

            .chip.red {
                background: rgba(214, 40, 40, 0.12);
                color: var(--red-600);
            }

            .chip.yellow {
                background: rgba(247, 201, 72, 0.2);
                color: #7a5c00;
            }

            .table {
                width: 100%;
                border-collapse: collapse;
                font-size: 0.9rem;
            }

            .table th, .table td {
                text-align: left;
                padding: 12px 8px;
                border-bottom: 1px solid rgba(15, 23, 42, 0.08);
            }

            .table th {
                color: var(--ink-700);
                font-weight: 600;
                font-size: 0.85rem;
            }

            .badge {
                padding: 4px 10px;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            .badge.blue {
                background: rgba(31, 77, 214, 0.12);
                color: var(--blue-700);
            }

            .badge.red {
                background: rgba(214, 40, 40, 0.14);
                color: var(--red-600);
            }

            .badge.yellow {
                background: rgba(247, 201, 72, 0.2);
                color: #7a5c00;
            }

            .asset {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 14px;
            }

            .asset-item {
                padding: 14px;
                border-radius: 12px;
                border: 1px dashed rgba(31, 77, 214, 0.25);
                background: #f8faff;
            }

            .asset-item strong {
                color: var(--ink-700);
            }

            .ideas {
                display: grid;
                gap: 12px;
            }

            .idea-item {
                padding: 14px;
                border-radius: 12px;
                border: 1px solid rgba(15, 23, 42, 0.08);
                background: #fff;
                display: grid;
                gap: 6px;
            }

            .idea-item a {
                color: var(--blue-700);
                font-weight: 600;
                font-size: 0.85rem;
            }

            .workflow {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 14px;
            }

            .workflow-step {
                padding: 16px;
                border-radius: 14px;
                background: linear-gradient(135deg, rgba(31, 77, 214, 0.12), rgba(214, 40, 40, 0.08));
                border: 1px solid rgba(31, 77, 214, 0.2);
            }

            .workflow-step h4 {
                font-size: 1rem;
                color: var(--blue-900);
                margin-bottom: 6px;
            }

            .footer {
                margin-top: 44px;
                padding: 20px;
                text-align: center;
                color: var(--ink-500);
                font-size: 0.9rem;
            }

            .reveal {
                animation: fadeUp 0.8s var(--ease) both;
            }

            .delay-1 { animation-delay: 0.1s; }
            .delay-2 { animation-delay: 0.2s; }
            .delay-3 { animation-delay: 0.3s; }

            @keyframes fadeUp {
                from {
                    opacity: 0;
                    transform: translateY(12px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @media (max-width: 720px) {
                .nav {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .hero-card {
                    padding: 24px;
                }

                .calendar-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .bar-chart {
                    height: 150px;
                }
            }
        </style>
    </head>
    <body>
        <div class="page">
            <nav class="nav reveal">
                <div class="brand">
                    <div class="brand-mark">TM</div>
                    Tesuji Marketing Planner
                </div>
                <div class="nav-actions">
                    <button class="btn btn-secondary">Buat Rencana</button>
                    <button class="btn btn-primary">Publikasikan Konten</button>
                </div>
            </nav>

            <section class="hero">
                <div class="hero-card reveal delay-1">
                    <h1>Kelola ide, produksi, sampai evaluasi konten dalam satu dashboard.</h1>
                    <p>Platform terpusat untuk perencanaan kalender, distribusi lintas kanal, evaluasi performa, dan kolaborasi tim konten.</p>
                    <div class="hero-meta">
                        <div class="pill">Kalender Bulanan & Mingguan</div>
                        <div class="pill">Status Progres Terpantau</div>
                        <div class="pill">Pusat Aset Terintegrasi</div>
                    </div>
                </div>
                <div class="grid">
                    <div class="card reveal delay-2">
                        <h3>Rencana Bulan Ini</h3>
                        <div class="stat-value">42</div>
                        <div class="stat-note">+12% dibanding bulan lalu</div>
                    </div>
                    <div class="card reveal delay-2">
                        <h3>Konten Siap Posting</h3>
                        <div class="stat-value">11</div>
                        <div class="stat-note">Butuh penjadwalan final</div>
                    </div>
                    <div class="card reveal delay-3">
                        <h3>Review Admin</h3>
                        <div class="stat-value">6</div>
                        <div class="stat-note">Dalam antrean pengecekan</div>
                    </div>
                    <div class="card reveal delay-3">
                        <h3>Sudah Posting</h3>
                        <div class="stat-value">25</div>
                        <div class="stat-note">Dominan di Instagram</div>
                    </div>
                </div>
            </section>

            <div class="section-title">
                <span>01</span>
                Dashboard Visual
            </div>
            <section class="charts">
                <div class="card reveal delay-1">
                    <h3>Distribusi Konten per Kanal</h3>
                    <div class="bar-chart">
                        <div class="bar" style="--h: 78%" data-label="Instagram">78%</div>
                        <div class="bar" style="--h: 62%" data-label="TikTok">62%</div>
                        <div class="bar" style="--h: 48%" data-label="Blog">48%</div>
                        <div class="bar" style="--h: 35%" data-label="YouTube">35%</div>
                    </div>
                </div>
                <div class="card reveal delay-2">
                    <h3>Komposisi Jenis Konten</h3>
                    <div class="pie" aria-label="Pie chart komposisi konten"></div>
                    <div class="legend">
                        <span><span class="dot" style="background: var(--blue-600);"></span> Artikel 45%</span>
                        <span><span class="dot" style="background: var(--red-600);"></span> Visual 27%</span>
                        <span><span class="dot" style="background: var(--yellow-500);"></span> Video 28%</span>
                    </div>
                </div>
            </section>

            <div class="section-title">
                <span>02</span>
                Perencanaan Konten
            </div>
            <section class="calendar reveal delay-1">
                <div class="calendar-header">
                    <div>
                        <h3>Kalender Konten - Februari</h3>
                        <p>Tim mengatur konten mingguan dan menambahkan status produksi.</p>
                    </div>
                    <div class="calendar-toggle">
                        <div class="toggle active">Bulanan</div>
                        <div class="toggle">Mingguan</div>
                    </div>
                </div>
                <div class="calendar-grid">
                    <div class="calendar-day"><strong>Sen</strong><span class="tag">Ide</span></div>
                    <div class="calendar-day highlight"><strong>Sel</strong><span class="tag">Produksi</span></div>
                    <div class="calendar-day"><strong>Rab</strong><span class="tag">Review</span></div>
                    <div class="calendar-day"><strong>Kam</strong><span class="tag">Siap Posting</span></div>
                    <div class="calendar-day"><strong>Jum</strong><span class="tag">Posting</span></div>
                    <div class="calendar-day"><strong>Sab</strong><span class="tag">Ide</span></div>
                    <div class="calendar-day"><strong>Min</strong><span class="tag">Riset</span></div>
                </div>
            </section>

            <div class="section-title">
                <span>03</span>
                Status Konten
            </div>
            <section class="status-grid reveal delay-1">
                <div class="status">Ide <span>10</span></div>
                <div class="status">Proses Produksi <span>8</span></div>
                <div class="status">Review Admin <span>6</span></div>
                <div class="status">Siap Posting <span>11</span></div>
                <div class="status">Sudah Posting <span>25</span></div>
            </section>

            <div class="section-title">
                <span>04</span>
                Kategori, Distribusi, dan Type
            </div>
            <section class="grid">
                <div class="card reveal delay-1">
                    <h3>Kategori Konten</h3>
                    <div class="chips">
                        <div class="chip">Konten General</div>
                        <div class="chip">Konten Peminatan</div>
                        <div class="chip">Konten Penguatan</div>
                    </div>
                </div>
                <div class="card reveal delay-2">
                    <h3>Distribusi Konten</h3>
                    <div class="chips">
                        <div class="chip red">Instagram</div>
                        <div class="chip red">TikTok</div>
                        <div class="chip red">Website/Blog</div>
                        <div class="chip red">YouTube</div>
                    </div>
                </div>
                <div class="card reveal delay-3">
                    <h3>Type Konten</h3>
                    <div class="chips">
                        <div class="chip yellow">Artikel</div>
                        <div class="chip yellow">Single Image</div>
                        <div class="chip yellow">Image Carousel</div>
                        <div class="chip yellow">Video</div>
                    </div>
                </div>
            </section>

            <div class="section-title">
                <span>05</span>
                Digital Asset Management
            </div>
            <section class="asset reveal delay-1">
                <div class="asset-item">
                    <strong>File Mentah</strong>
                    <p>Video teaser produk, raw footage, foto campaign.</p>
                </div>
                <div class="asset-item">
                    <strong>Naskah & Caption</strong>
                    <p>Caption final, variasi copywriting, hashtag list.</p>
                </div>
                <div class="asset-item">
                    <strong>Checklist Admin</strong>
                    <p>Admin review visual dan copy sebelum publish.</p>
                </div>
            </section>

            <div class="section-title">
                <span>06</span>
                Bank Ide
            </div>
            <section class="ideas reveal delay-2">
                <div class="idea-item">
                    <strong>Tren TikTok edukasi 30 detik</strong>
                    <p>Ide video pendek tentang tips cepat menggunakan produk.</p>
                    <a href="#">Referensi: tiktok.com/@brand/short-tip</a>
                </div>
                <div class="idea-item">
                    <strong>Carousel before-after</strong>
                    <p>Konten perbandingan hasil sebelum dan sesudah.</p>
                    <a href="#">Referensi: instagram.com/p/carousel-idea</a>
                </div>
                <div class="idea-item">
                    <strong>Artikel insight industri</strong>
                    <p>Rangkuman tren terbaru untuk blog bulanan.</p>
                    <a href="#">Referensi: blog.com/insight-tren</a>
                </div>
            </section>

            <div class="section-title">
                <span>07</span>
                Rencana Konten Terbaru
            </div>
            <section class="card reveal delay-1">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul Konten</th>
                            <th>Platform</th>
                            <th>Rencana Tayang</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Tips carousel onboarding</td>
                            <td>Instagram</td>
                            <td>08 Feb</td>
                            <td><span class="badge blue">Proses Produksi</span></td>
                        </tr>
                        <tr>
                            <td>Video demo fitur baru</td>
                            <td>TikTok</td>
                            <td>11 Feb</td>
                            <td><span class="badge yellow">Review Admin</span></td>
                        </tr>
                        <tr>
                            <td>Artikel insight Q1</td>
                            <td>Website/Blog</td>
                            <td>15 Feb</td>
                            <td><span class="badge red">Siap Posting</span></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <div class="section-title">
                <span>08</span>
                Alur Kerja
            </div>
            <section class="workflow reveal delay-1">
                <div class="workflow-step">
                    <h4>Planning</h4>
                    <p>Tim memasukkan rencana konten ke kalender aplikasi.</p>
                </div>
                <div class="workflow-step">
                    <h4>Approval Ide</h4>
                    <p>Admin memberikan komentar atau persetujuan.</p>
                </div>
                <div class="workflow-step">
                    <h4>Production</h4>
                    <p>Tim mengunggah hasil jadi konten ke aplikasi.</p>
                </div>
                <div class="workflow-step">
                    <h4>Final Review</h4>
                    <p>Admin mengecek kualitas visual dan teks hingga siap posting.</p>
                </div>
            </section>

            <footer class="footer">
                Platform konten marketing ini siap diintegrasikan dengan workflow tim dan kanal distribusi.
            </footer>
        </div>
    </body>
</html>
