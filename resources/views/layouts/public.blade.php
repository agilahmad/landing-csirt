<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CSIRT MKRI')</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/vendors.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563EB;
            --primary-hover: #1D4ED8;
            --primary-light: #EFF6FF;
            --primary-mid: #DBEAFE;
            --accent: #0EA5E9;
            --accent-light: #E0F2FE;
            --success: #10B981;
            --warning: #F59E0B;
            --text-dark: #0F172A;
            --text-mid: #334155;
            --text-muted: #64748B;
            --text-light: #94A3B8;
            --border: #E2E8F0;
            --border-light: #F1F5F9;
            --bg: #F8FAFF;
            --shadow: 0 4px 20px rgba(37,99,235,.08), 0 1px 4px rgba(0,0,0,.04);
            --shadow-lg: 0 12px 40px rgba(37,99,235,.12), 0 4px 12px rgba(0,0,0,.06);
            --shadow-xl: 0 24px 64px rgba(37,99,235,.14), 0 8px 24px rgba(0,0,0,.07);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-dark);
            overflow-x: hidden;
            line-height: 1.6;
        }

        .sms-nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1050;
            height: 68px;
            background: rgba(255,255,255,.93);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border);
            transition: box-shadow .3s;
        }
        .sms-nav.scrolled { box-shadow: var(--shadow); }

        .sms-nav-inner {
            height: 100%;
            display: flex;
            align-items: center;
            padding: 0 32px;
            gap: 24px;
            max-width: 1280px;
            margin: 0 auto;
        }

        .sms-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .sms-logo-img { height: 36px; width: auto; display: block; }
        .sms-logo-text { line-height: 1; }
        .sms-logo-text strong { display: block; font-size: 14px; font-weight: 800; color: var(--text-dark); }
        .sms-logo-text small { display: block; font-size: 9px; font-weight: 500; letter-spacing: 1.5px; text-transform: uppercase; color: var(--text-muted); margin-top: 2px; }

        .sms-nav-list {
            list-style: none;
            margin: 0 auto;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 2px;
        }
        .sms-nav-list a {
            display: block;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 13.5px;
            font-weight: 500;
            padding: 7px 12px;
            border-radius: 8px;
            transition: color .2s, background .2s;
        }
        .sms-nav-list a:hover, .sms-nav-list a.active { color: var(--primary); background: var(--primary-light); }
        .sms-nav-list a.active { font-weight: 600; background: transparent; }

        .sms-btn-login {
            flex-shrink: 0;
            background: var(--primary);
            color: #fff !important;
            padding: 8px 20px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s, box-shadow .2s, transform .2s;
            white-space: nowrap;
            display: none;
        }
        .sms-btn-login:hover {
            background: var(--primary-hover);
            box-shadow: 0 6px 20px rgba(37,99,235,.35);
            transform: translateY(-1px);
        }

        .sms-hamburger {
            display: none;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 4px;
            flex-shrink: 0;
            margin-left: auto;
        }
        .sms-hamburger span { display: block; width: 22px; height: 2px; background: var(--text-dark); border-radius: 2px; transition: all .3s; }

        .sms-mobile-nav {
            display: none;
            position: fixed;
            top: 68px; left: 0; right: 0; bottom: 0;
            background: #fff;
            z-index: 1049;
            padding: 24px 20px;
            flex-direction: column;
            gap: 4px;
            border-top: 1px solid var(--border);
            overflow-y: auto;
        }
        .sms-mobile-nav.open { display: flex; }
        .sms-mobile-nav a { display: block; text-decoration: none; color: var(--text-muted); font-size: 15px; font-weight: 600; padding: 12px 16px; border-radius: 10px; transition: color .2s, background .2s; }
        .sms-mobile-nav a:hover { color: var(--primary); background: var(--primary-light); }
        .sms-mobile-nav .sms-mobile-login { margin-top: 12px; background: var(--primary); color: #fff !important; text-align: center; border-radius: 10px; }
        .sms-mobile-nav .sms-mobile-login:hover { background: var(--primary-hover); }

        .sms-footer {
            padding: 60px 0 36px;
            background: #fff;
            border-top: 1px solid var(--border);
        }
        .sms-footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
            display: grid;
            grid-template-columns: 1fr 1.3fr 1fr;
            gap: 40px;
        }
        .sms-fcol-title { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .8px; color: var(--text-dark); margin-bottom: 18px; }
        .sms-flinks { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
        .sms-flinks a { text-decoration: none; font-size: 13.5px; color: var(--text-muted); font-weight: 500; transition: color .2s; }
        .sms-flinks a:hover { color: var(--primary); }
        .sms-footer-bottom {
            max-width: 1280px;
            margin: 36px auto 0;
            padding: 28px 32px 0;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .sms-footer-copy { font-size: 12.5px; color: var(--text-muted); }

        @media (min-width: 992px) {
            .sms-nav-list { display: flex !important; }
            .sms-btn-login { display: inline-flex !important; align-items: center; justify-content: center; }
        }
        @media (max-width: 991.98px) {
            .sms-hamburger { display: flex; }
        }
        @media (max-width: 767px) {
            .sms-nav-inner { padding: 0 20px; }
            .sms-footer-inner { grid-template-columns: 1fr; gap: 28px; }
            .sms-footer-inner { padding: 0 20px; }
            .sms-footer-bottom { padding: 20px 20px 0; }
        }
    </style>
    @stack('css')
</head>
<body>

<nav class="sms-nav" id="smsNav">
    <div class="sms-nav-inner">
        <a href="/" class="sms-logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="sms-logo-img">
            <div class="sms-logo-text">
                <strong>CSIRT</strong>
                <small>Mahkamah Konstitusi</small>
            </div>
        </a>
        <ul class="sms-nav-list">
            <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ request()->is('/') ? '#beranda' : '/#beranda' }}">Beranda</a></li>
            <li><a href="{{ request()->is('/') ? '#tentang' : '/#tentang' }}">Tentang</a></li>
            <li><a href="{{ request()->is('/') ? '#rcf' : '/#rcf' }}">RCF-2350</a></li>
            <li><a href="{{ request()->is('/') ? '#pedoman' : '/#pedoman' }}">Panduan Pedoman Teknis</a></li>
            <li><a href="{{ request()->is('/') ? '#berita' : '/#berita' }}" class="{{ request()->routeIs('news.*') ? 'active' : '' }}">Berita</a></li>
            <li><a href="{{ request()->is('/') ? '#hubungi' : '/#hubungi' }}">Hubungi Kami</a></li>
        </ul>
        @guest
            <a href="#" class="sms-btn-login">Login</a>
        @endguest
        @auth
            <a href="#" class="sms-btn-login">Dashboard</a>
        @endauth
        <button class="sms-hamburger" id="smsHbg" onclick="smsToggle()" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<div class="sms-mobile-nav" id="smsMM">
    <a href="/" onclick="smsClose()">Home</a>
    <a href="{{ request()->is('/') ? '#beranda' : '/#beranda' }}" onclick="smsClose()">Beranda</a>
    <a href="{{ request()->is('/') ? '#tentang' : '/#tentang' }}" onclick="smsClose()">Tentang</a>
    <a href="{{ request()->is('/') ? '#rcf' : '/#rcf' }}" onclick="smsClose()">RCF</a>
    <a href="{{ request()->is('/') ? '#pedoman' : '/#pedoman' }}" onclick="smsClose()">Pedoman</a>
    <a href="{{ request()->is('/') ? '#berita' : '/#berita' }}" onclick="smsClose()">Berita</a>
    <a href="{{ request()->is('/') ? '#hubungi' : '/#hubungi' }}" onclick="smsClose()">Hubungi Kami</a>
    @guest
        <a href="#" onclick="smsClose()" class="sms-mobile-login">Login</a>
    @endguest
    @auth
        <a href="#" onclick="smsClose()" class="sms-mobile-login">Dashboard</a>
    @endauth
</div>

@yield('content')

<footer class="sms-footer">
    <div class="sms-footer-inner">
        <div>
            <h3 style="margin-bottom:12px;font-weight:800;font-size:16px;">MKRI</h3>
            <p style="font-size:13.5px;color:var(--text-muted);line-height:1.75;">
                Jl. Medan Merdeka Barat No.6.<br>
                Jakarta Pusat, 10110<br>
                Indonesia
            </p>
            <p style="margin-top:12px;font-size:13.5px;color:var(--text-muted);line-height:1.75;">
                <strong>Telepon:</strong> +6221 23529000<br>
                <strong>Email:</strong> office@mkri.id
            </p>
        </div>
        <div>
            <h5 class="sms-fcol-title">Unit Kerja</h5>
            <ul class="sms-flinks">
                <li><a href="https://kepaniteraan.mkri.id/" target="_blank">Kepaniteraan</a></li>
                <li><a href="https://perencanaan.mkri.id/" target="_blank">Biro Perencanaan dan Keuangan</a></li>
                <li><a href="https://sdm.mkri.id/" target="_blank">Biro Sumber Daya Manusia dan Organisasi</a></li>
                <li><a href="https://hukum.mkri.id/" target="_blank">Biro Hukum dan Administrasi Kepaniteraan</a></li>
                <li><a href="https://humas.mkri.id/" target="_blank">Biro Hubungan Masyarakat dan Protokol</a></li>
                <li><a href="https://umum.mkri.id/" target="_blank">Biro Umum</a></li>
                <li><a href="https://pusdik.mkri.id/" target="_blank">Pusat Pendidikan Pancasila dan Konstitusi</a></li>
                <li><a href="https://puslit.mkri.id/" target="_blank">Pusat Penelitian Pengkajian Perkara, dan Pengelolaan Pustaka</a></li>
                <li><a href="https://inspektorat.mkri.id/" target="_blank">Inspektorat</a></li>
            </ul>
        </div>
        <div>
            <h5 class="sms-fcol-title">Media Sosial</h5>
            <ul class="sms-flinks">
                <li><a href="https://x.com/officialMKRI" target="_blank">Twitter</a></li>
                <li><a href="https://www.facebook.com/officialMKRI" target="_blank">Facebook</a></li>
                <li><a href="https://www.instagram.com/mahkamahkonstitusi/" target="_blank">Instagram</a></li>
                <li><a href="https://www.youtube.com/mahkamahkonstitusi" target="_blank">YouTube</a></li>
            </ul>
        </div>
    </div>
    <div class="sms-footer-bottom">
        <p class="sms-footer-copy">© {{ date('Y') }} MKRI. All Rights Reserved</p>
    </div>
</footer>

<script>
    window.addEventListener('scroll', function () {
        document.getElementById('smsNav').classList.toggle('scrolled', window.scrollY > 20);
    });
    function smsToggle() { document.getElementById('smsMM').classList.toggle('open'); }
    function smsClose() { document.getElementById('smsMM').classList.remove('open'); }
    document.querySelectorAll('a[href^="#"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var t = document.querySelector(a.getAttribute('href'));
            if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }
        });
    });
</script>
@stack('js')
</body>
</html>