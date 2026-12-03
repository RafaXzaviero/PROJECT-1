<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Layanan & Tracking Informasi Publik') - PPID Pelaksana Bappeda Provinsi Jawa Tengah</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
</head>
<body>
@php
    $menu = [
        'home'      => ['🏠', 'Beranda PPID', 'home', []],
        'dip'       => ['📂', 'Daftar Informasi Publik (DIP)', 'dip', []],
        'permohonan'=> ['📝', 'Permohonan Informasi', 'permohonan', []],
        'tracking'  => ['🔍', 'Tracking Status Permohonan', 'tracking', []],
        'keberatan' => ['⚖️', 'Pengajuan Keberatan', 'keberatan', []],
        'pengaduan' => ['📢', 'Pengaduan Masyarakat', 'pengaduan', []],
        'skm'       => ['⭐', 'Survey Kepuasan (SKM)', 'skm', []],
        'anggaran'  => ['💰', 'Anggaran (DPA, LRA & Realisasi)', 'anggaran', []],
        'dokumen'   => ['📑', 'Dokumen, SK & SOP PPID', 'dokumen', []],
        'laporan'   => ['📄', 'Laporan Akhir PPID', 'laporan', []],
        'berita'    => ['📰', 'Berita & Kegiatan', 'berita', []],
        'register'  => ['📋', 'Register Pemohon Informasi', 'register-pemohon', []],
        'faq'       => ['❓', 'Pertanyaan & Jawaban (FAQ)', 'faq', []],
        'kontak'    => ['📞', 'Kontak & Sekretariat', 'kontak', []],
    ];
    $active = $active ?? 'home';
@endphp

<div class="hero-wrapper">
    <nav class="navbar">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo TIM PPID BAPPEDA JATENG">
            <div class="brand-text">
                <h1>PPID BAPPEDA</h1>
                <span>PROVINSI JAWA TENGAH</span>
            </div>
        </a>
        <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="main-nav-links" onclick="toggleMobileNav()">
            ☰ Menu
        </button>
        <div class="nav-links" id="main-nav-links">
            <div class="nav-item">
                <a href="{{ route('home') }}">BERANDA</a>
            </div>
            <div class="nav-item">
                <a href="{{ route('profil') }}#konten">PROFIL ▾</a>
                <div class="nav-dropdown">
                    <a href="{{ route('profil') }}#sekilas">Sekilas PPID</a>
                    <a href="{{ route('profil') }}#visi-misi">Visi &amp; Misi</a>
                    <a href="{{ route('profil') }}#tugas-fungsi">Tugas &amp; Fungsi</a>
                    <a href="{{ route('profil') }}#struktur">Struktur PPID</a>
                    <a href="{{ route('profil') }}#dasar-hukum">Dasar Hukum PPID</a>
                </div>
            </div>
            <div class="nav-item">
                <a href="{{ route('dokumen') }}#konten">DOKUMEN ▾</a>
                <div class="nav-dropdown">
                    <a href="{{ route('dokumen') }}#konten">Semua Dokumen PPID</a>
                    <a href="{{ route('dokumen', ['kategori' => 'sk']) }}#konten">SK PPID &amp; Standar Pelayanan</a>
                    <a href="{{ route('sop') }}#konten">SOP PPID</a>
                    <a href="{{ route('laporan') }}#konten">Laporan Akhir PPID</a>
                    <a href="{{ route('anggaran') }}#konten">Anggaran &amp; DPA PPID</a>
                    <a href="{{ route('dokumen', ['kategori' => 'materi']) }}#konten">Download Materi</a>
                </div>
            </div>
            <div class="nav-item">
                <a href="{{ route('dip') }}#konten">INFORMASI PUBLIK ▾</a>
                <div class="nav-dropdown">
                    <a href="{{ route('dip', ['klasifikasi' => 'berkala']) }}#konten">Informasi Berkala</a>
                    <a href="{{ route('dip', ['klasifikasi' => 'serta-merta']) }}#konten">Informasi Serta Merta</a>
                    <a href="{{ route('dip', ['klasifikasi' => 'setiap-saat']) }}#konten">Informasi Setiap Saat</a>
                    <a href="{{ route('dip', ['klasifikasi' => 'dikecualikan']) }}#konten">Yang Dikecualikan</a>
                    <a href="{{ route('berita') }}#konten">Berita &amp; Kegiatan</a>
                    <a href="{{ route('register-pemohon') }}#konten">Register Pemohon Informasi</a>
                    <a href="{{ route('faq') }}#konten">Pertanyaan &amp; Jawaban (FAQ)</a>
                </div>
            </div>
            <div class="nav-item">
                <a href="{{ route('standar-layanan') }}#konten">STANDAR LAYANAN ▾</a>
                <div class="nav-dropdown">
                    <a href="{{ route('standar-layanan') }}#maklumat">Maklumat &amp; Alur Layanan</a>
                    <a href="{{ route('permohonan') }}#konten">Permohonan Informasi</a>
                    <a href="{{ route('tracking') }}#konten">Tracking Status Permohonan</a>
                    <a href="{{ route('keberatan') }}#konten">Pengajuan Keberatan</a>
                    <a href="{{ route('standar-layanan') }}#sengketa">Prosedur Sengketa Informasi</a>
                    <a href="{{ route('pengaduan') }}#konten">Pengaduan Masyarakat</a>
                    <a href="{{ route('skm') }}#konten">Survey Kepuasan Masyarakat</a>
                </div>
            </div>
            <div class="nav-item">
                <a href="{{ route('kontak') }}#konten">KONTAK</a>
            </div>
            <a class="btn-nav-cta" href="{{ route('permohonan') }}#konten">Ajukan Permohonan</a>
        </div>
    </nav>

    <section class="hero-section">
        <div class="hero-glass-card">
            <span class="hero-pill">PPID PELAKSANA BAPPEDA PROV. JATENG</span>
            <h2>Layanan &amp; Keterbukaan Informasi Publik</h2>
            <p>Mewujudkan tata kelola pemerintahan yang transparan, partisipatif, dan akuntabel melalui layanan satu pintu informasi perencanaan pembangunan daerah Provinsi Jawa Tengah.</p>
            <div class="hero-btns">
                <a class="btn-hero-white" href="{{ route('permohonan') }}#konten">Ajukan Permohonan</a>
                <a class="btn-hero-outline" href="{{ route('tracking') }}#konten">Lacak Status (Token)</a>
                <a class="btn-hero-outline" href="{{ route('dip') }}#konten">Lihat DIP</a>
            </div>
        </div>
    </section>
</div>

<main class="main-container" id="konten">
    <aside>
        <button type="button" class="mobile-layanan-toggle" onclick="document.getElementById('aside-cat-list').classList.toggle('open')">
            <span>☰ Menu Layanan PPID</span>
            <span>▾</span>
        </button>
        <h3 class="sidebar-title">Menu Layanan PPID</h3>
        <div class="category-list aside-nav-collapsible" id="aside-cat-list">
            @foreach ($menu as $key => [$icon, $label, $routeName])
                <a class="cat-btn {{ $active === $key ? 'active' : '' }}" href="{{ route($routeName) }}#konten">
                    <span class="cat-icon">{{ $icon }}</span>
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </div>

        @if (!empty($activePoll) && $activePoll->options->count() > 0)
            @php($totalVotes = max(1, $activePoll->options->sum('votes_count')))
            <div class="side-widget">
                <h4>📊 Jajak Pendapat</h4>
                <p style="font-size:13px;font-weight:600;color:#1E293B;margin-bottom:10px;">{{ $activePoll->pertanyaan }}</p>

                @if (session('poll_success'))
                    <div class="flash ok" style="font-size:12px;padding:8px 10px;">{{ session('poll_success') }}</div>
                @endif
                @error('poll')
                    <div class="flash err" style="font-size:12px;padding:8px 10px;">{{ $message }}</div>
                @enderror

                <form method="POST" action="{{ route('poll.vote', $activePoll) }}">
                    @csrf
                    @foreach ($activePoll->options as $opt)
                        @php($pct = round(($opt->votes_count / $totalVotes) * 100, 1))
                        <label class="poll-opt">
                            <input type="radio" name="option_id" value="{{ $opt->id }}" required>
                            <span>{{ $opt->label }}</span>
                        </label>
                        <div class="poll-bar-wrap">
                            <div class="poll-bar-head">
                                <span>{{ $opt->votes_count }} suara</span>
                                <span>{{ $pct }}%</span>
                            </div>
                            <div class="poll-bar"><span style="width: {{ $pct }}%"></span></div>
                        </div>
                    @endforeach
                    <button type="submit" class="btn-submit" style="width:100%;margin-top:10px;padding:9px 14px;font-size:13px;">Kirim Pilihan</button>
                </form>
            </div>
        @endif

        <div class="side-widget">
            <h4>🔗 Kanal Resmi</h4>
            <div class="kanal-bar"></div>
            <div class="kanal-grid">
                <a class="kanal-item" href="https://bappeda.jatengprov.go.id" target="_blank" rel="noopener" title="Bappeda Provinsi Jawa Tengah">
                    <img src="{{ asset('images/ppid/logo-bappedajateng.jpg') }}" alt="Bappeda Jateng">
                </a>
                <a class="kanal-item" href="https://laporgub.jatengprov.go.id" target="_blank" rel="noopener" title="LaporGub! Provinsi Jawa Tengah (SMS 081-129-20200)">
                    <img src="{{ asset('images/ppid/logo-lapor-gub.png') }}" alt="LaporGub!">
                </a>
                <a class="kanal-item" href="https://jatengprov.go.id" target="_blank" rel="noopener" title="Portal Resmi Provinsi Jawa Tengah">
                    <img src="{{ asset('images/ppid/logo-jatengprov.jpg') }}" alt="Provinsi Jawa Tengah">
                </a>
                <a class="kanal-item" href="https://kip.jatengprov.go.id" target="_blank" rel="noopener" title="Komisi Informasi Provinsi Jawa Tengah">
                    <img src="{{ asset('images/ppid/banner-kipjateng.png') }}" alt="Komisi Informasi Provinsi Jawa Tengah">
                </a>
                <a class="kanal-item" href="https://kpid.jatengprov.go.id" target="_blank" rel="noopener" title="KPID Provinsi Jawa Tengah">
                    <img src="{{ asset('images/ppid/logo-kpid.jpg') }}" alt="KPID Provinsi Jawa Tengah">
                </a>
                <a class="kanal-item" href="https://lpse.jatengprov.go.id" target="_blank" rel="noopener" title="LPSE Provinsi Jawa Tengah">
                    <img src="{{ asset('images/ppid/logo-lpse.jpg') }}" alt="LPSE Jawa Tengah">
                </a>
            </div>
        </div>
    </aside>

    <section>
        <div class="tab-panel active">
            @yield('content')
        </div>
    </section>
</main>

<footer class="footer-wrapper">
    <div class="footer-cta-container">
        <div class="footer-cta-box">
            <div class="footer-cta-inner">
                <div class="footer-cta-content">
                    <h3>Butuh Bantuan Layanan Informasi Publik?</h3>
                    <p>Tim PPID Pelaksana Bappeda Provinsi Jawa Tengah siap membantu kebutuhan data perencanaan pembangunan daerah secara cepat, transparan, dan tanpa biaya.</p>
                    <a class="btn-cta-white" href="{{ route('permohonan') }}#konten">Ajukan Permohonan Informasi</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-main">
        <div>
            <div class="footer-brand-header">
                <img src="{{ asset('images/logo.png') }}" alt="Logo PPID Bappeda Jateng">
                <div>
                    <div class="footer-brand-title">PPID BAPPEDA</div>
                    <div class="footer-brand-sub">Provinsi Jawa Tengah</div>
                </div>
            </div>
            <div class="footer-hq-title">Sekretariat PPID Bappeda Prov. Jateng</div>
            <p class="footer-address">Jl. Pemuda No. 127 - 133, Sekayu, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50132<br>Telp. (024) 351 5591 | Fax. (024) 354 6802</p>
            <div class="footer-org-legal">BAPPEDA PROVINSI JAWA TENGAH</div>
        </div>

        <div class="footer-col">
            <h4>Layanan PPID</h4>
            <ul>
                <li><a href="{{ route('tracking') }}#konten"><span>Tracking Permohonan</span> <span class="pill-badge-footer">TOKEN + SMTP</span></a></li>
                <li><a href="{{ route('permohonan') }}#konten">Permohonan Informasi</a></li>
                <li><a href="{{ route('keberatan') }}#konten">Pengajuan Keberatan</a></li>
                <li><a href="{{ route('pengaduan') }}#konten">Pengaduan Masyarakat</a></li>
                <li><a href="{{ route('skm') }}#konten">Survey Kepuasan (SKM)</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Informasi Publik</h4>
            <ul>
                <li><a href="{{ route('dip', ['klasifikasi' => 'berkala']) }}#konten">Informasi Berkala</a></li>
                <li><a href="{{ route('dip', ['klasifikasi' => 'serta-merta']) }}#konten">Informasi Serta-Merta</a></li>
                <li><a href="{{ route('dip', ['klasifikasi' => 'setiap-saat']) }}#konten">Informasi Setiap Saat</a></li>
                <li><a href="{{ route('dip', ['klasifikasi' => 'dikecualikan']) }}#konten">Yang Dikecualikan</a></li>
                <li><a href="{{ route('anggaran') }}#konten">Anggaran (DPA &amp; LRA)</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Publikasi &amp; Tautan</h4>
            <ul>
                <li><a href="{{ route('laporan') }}#konten">Laporan Akhir PPID</a></li>
                <li><a href="{{ route('berita') }}#konten">Berita &amp; Kegiatan</a></li>
                <li><a href="{{ route('standar-layanan') }}#konten">Maklumat &amp; SOP Layanan</a></li>
                <li><a href="{{ route('faq') }}#konten">Pertanyaan &amp; Jawaban</a></li>
                <li><a href="{{ route('kontak') }}#konten">Kontak Sekretariat</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-copyright">© {{ date('Y') }} PPID Pelaksana Bappeda Provinsi Jawa Tengah | Hak Cipta Dilindungi Undang-Undang</div>
        <div class="footer-socials">
            <a class="social-box" href="https://www.instagram.com/bappeda_jateng/" target="_blank" rel="noopener" title="Instagram">IG</a>
            <a class="social-box" href="https://www.facebook.com/bappedaProvJateng/" target="_blank" rel="noopener" title="Facebook">f</a>
            <a class="social-box" href="https://twitter.com/Bappeda_Jateng" target="_blank" rel="noopener" title="X / Twitter">X</a>
            <a class="social-box" href="https://www.youtube.com/channel/UCEUNXeQuACilvf4uh_SLlgA" target="_blank" rel="noopener" title="YouTube">▶</a>
        </div>
    </div>
</footer>
<script>
    function toggleMobileNav() {
        const nav = document.getElementById('main-nav-links');
        const btn = document.querySelector('.nav-toggle');
        if (!nav) return;
        const open = nav.classList.toggle('open');
        if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    document.querySelectorAll('.nav-item > a').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            if (window.innerWidth <= 960) {
                const dropdown = this.parentElement.querySelector('.nav-dropdown');
                if (dropdown) {
                    e.preventDefault();
                    this.parentElement.classList.toggle('open');
                }
            }
        });
    });
</script>
</body>
</html>
