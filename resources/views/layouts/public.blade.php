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
        --primary-mid: #BFDBFE;
        --accent: #0EA5E9;
        --accent-light: #E0F2FE;
        --bg: #F8FAFC;
        --border: #E2E8F0;
        --text-dark: #0F172A;
        --text-mid: #334155;
        --text-muted: #64748B;
        --text-light: #94A3B8;
        --shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.06);
        --shadow-lg: 0 10px 30px rgba(0,0,0,.08);
        --shadow-xl: 0 20px 60px rgba(0,0,0,.1);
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

    .container { max-width: 1280px; margin: 0 auto; padding: 0 32px; }
    .mb-5 { margin-bottom: 48px; }
    .mb-2 { margin-bottom: 24px; }

    /* NAV */
    .sms-nav {
        position: fixed; top: 0; left: 0; right: 0;
        z-index: 1050; height: 68px;
        background: rgba(255,255,255,.93);
        backdrop-filter: blur(18px);
        border-bottom: 1px solid var(--border);
        transition: box-shadow .3s;
    }
    .sms-nav.scrolled { box-shadow: var(--shadow); }
    .sms-nav-inner {
        height: 100%; display: flex; align-items: center;
        padding: 0 32px; gap: 24px;
        max-width: 1280px; margin: 0 auto;
    }
    .sms-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0; }
    .sms-logo-img { height: 36px; width: auto; display: block; }
    .sms-logo-text strong { display: block; font-size: 14px; font-weight: 800; color: var(--text-dark); }
    .sms-logo-text small {
        display: block; font-size: 9px; font-weight: 500;
        letter-spacing: 1.5px; text-transform: uppercase;
        color: var(--text-muted); margin-top: 2px;
    }
    .sms-nav-list { list-style: none; margin: 0 auto; padding: 0; display: none; align-items: center; gap: 2px; }
    .sms-nav-list a {
        display: block; text-decoration: none; color: var(--text-muted);
        font-size: 13.5px; font-weight: 500; padding: 7px 12px;
        border-radius: 8px; transition: color .2s, background .2s;
    }
    .sms-nav-list a:hover, .sms-nav-list a.active { color: var(--primary); background: var(--primary-light); }
    .sms-btn-login {
        flex-shrink: 0; background: var(--primary); color: #fff !important;
        padding: 8px 20px; border-radius: 9px; font-size: 13.5px; font-weight: 600;
        text-decoration: none; transition: background .2s, box-shadow .2s, transform .2s;
        white-space: nowrap; display: none;
    }
    .sms-btn-login:hover {
        background: var(--primary-hover);
        box-shadow: 0 6px 20px rgba(37,99,235,.35);
        transform: translateY(-1px);
    }
    .sms-hamburger {
        display: flex; flex-direction: column; justify-content: center; gap: 5px;
        background: transparent; border: none; cursor: pointer; padding: 4px;
        flex-shrink: 0; margin-left: auto;
    }
    .sms-hamburger span { display: block; width: 22px; height: 2px; background: var(--text-dark); border-radius: 2px; transition: all .3s; }
    .sms-hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .sms-hamburger.open span:nth-child(2) { opacity: 0; }
    .sms-hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
    .sms-mobile-nav {
        display: none; position: fixed; top: 68px; left: 0; right: 0; bottom: 0;
        background: #fff; z-index: 1049; padding: 24px 20px;
        flex-direction: column; gap: 4px;
        border-top: 1px solid var(--border); overflow-y: auto;
    }
    .sms-mobile-nav.open { display: flex; }
    .sms-mobile-nav a {
        display: block; text-decoration: none; color: var(--text-muted);
        font-size: 15px; font-weight: 600; padding: 12px 16px;
        border-radius: 10px; transition: color .2s, background .2s;
    }
    .sms-mobile-nav a:hover { color: var(--primary); background: var(--primary-light); }
    .sms-mobile-nav .sms-mobile-login { margin-top: 12px; background: var(--primary); color: #fff !important; text-align: center; border-radius: 10px; }
    .sms-mobile-nav .sms-mobile-login:hover { background: var(--primary-hover); }

    /* FOOTER */
    .sms-footer { padding: 60px 0 36px; background: #fff; border-top: 1px solid var(--border); }
    .sms-footer-inner {
        max-width: 1280px; margin: 0 auto; padding: 0 32px;
        display: grid; grid-template-columns: 1fr 1.3fr 1fr; gap: 40px;
    }
    .sms-fcol-title { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .8px; color: var(--text-dark); margin-bottom: 18px; }
    .sms-flinks { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
    .sms-flinks a { text-decoration: none; font-size: 13.5px; color: var(--text-muted); font-weight: 500; transition: color .2s; }
    .sms-flinks a:hover { color: var(--primary); }
    .sms-footer-bottom {
        max-width: 1280px; margin: 36px auto 0; padding: 28px 32px 0;
        border-top: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
    }
    .sms-footer-copy { font-size: 12.5px; color: var(--text-muted); }

    /* SECTIONS */
    .sms-section { padding: 88px 0; background: var(--bg); }
    .sms-section-w { padding: 88px 0; background: #fff; }
    .sms-section-tag {
        display: inline-flex; align-items: center; gap: 8px;
        color: var(--primary); font-size: 11px; font-weight: 700;
        letter-spacing: 2px; text-transform: uppercase; margin-bottom: 10px;
    }
    .sms-section-tag::before { content: ''; width: 16px; height: 2px; background: var(--primary); border-radius: 2px; }
    .sms-section-title { font-size: clamp(24px,3.5vw,40px); font-weight: 800; line-height: 1.12; letter-spacing: -.8px; color: var(--text-dark); margin-bottom: 12px; }
    .sms-section-desc { font-size: 15px; color: var(--text-muted); line-height: 1.75; }

    /* BUTTONS */
    .sms-btn-primary {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--primary); color: #fff; padding: 12px 24px;
        border-radius: 9px; font-size: 14px; font-weight: 700;
        text-decoration: none; border: none; cursor: pointer;
        transition: background .2s, transform .2s, box-shadow .2s;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .sms-btn-primary:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(37,99,235,.32); color: #fff; }
    .sms-btn-outline {
        display: inline-flex; align-items: center; gap: 8px;
        background: #fff; color: var(--text-mid); padding: 12px 24px;
        border-radius: 9px; font-size: 14px; font-weight: 600;
        text-decoration: none; border: 1.5px solid var(--border); transition: all .25s;
    }
    .sms-btn-outline:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-2px); box-shadow: var(--shadow); }

    /* REVEAL */
    .sms-reveal { opacity: 0; transform: translateY(20px); transition: opacity .6s ease, transform .6s ease; }
    .sms-reveal.on { opacity: 1; transform: translateY(0); }

    /* HERO SLIDER */
    .sms-hero-slider { position: relative; width: 100%; height: 100vh; min-height: 560px; overflow: hidden; margin-top: 68px; }
    .sms-slide { position: absolute; inset: 0; display: flex; align-items: center; opacity: 0; transition: opacity .8s ease; pointer-events: none; }
    .sms-slide.active { opacity: 1; pointer-events: auto; }
    .sms-slide-bg { position: absolute; inset: 0; background-size: cover; background-position: center; }
    .sms-slide-overlay { position: absolute; inset: 0; background: linear-gradient(90deg, rgba(10,30,70,.78) 0%, rgba(10,30,70,.42) 60%, transparent 100%); }
    .sms-slide-1 .sms-slide-bg { background-image: url('assets/images/banner/landing1.png'); background-color: #0A3272; }
    .sms-slide-2 .sms-slide-bg { background-image: url('assets/images/banner/landing2.jpg'); background-color: #0C2A50; }
    .sms-slide-3 .sms-slide-bg { background-image: url('assets/images/banner/landing3.png'); background-color: #082448; }
    .sms-slide-content { position: relative; z-index: 2; padding: 0 64px; max-width: 680px; animation: smsSlideIn .7s ease both; }
    @keyframes smsSlideIn { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
    .sms-slide-title { font-size: clamp(30px,4.5vw,58px); font-weight: 800; line-height: 1.1; letter-spacing: -1px; color: #fff; margin-bottom: 18px; }
    .sms-slide-title span { color: #93C5FD; }
    .sms-slider-controls { position: absolute; bottom: 36px; left: 64px; z-index: 10; display: flex; align-items: center; gap: 10px; }
    .sms-slider-dot { width: 8px; height: 8px; border-radius: 100px; background: rgba(255,255,255,.4); border: none; cursor: pointer; transition: all .3s; padding: 0; }
    .sms-slider-dot.active { width: 28px; background: #fff; }
    .sms-slider-arrows { position: absolute; bottom: 28px; right: 64px; z-index: 10; display: flex; gap: 8px; }
    .sms-slider-arr { width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.25); color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all .25s; }
    .sms-slider-arr:hover { background: rgba(255,255,255,.25); }
    .sms-slider-arr svg { pointer-events: none; }

    /* RCF */
    .sms-rcf-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; }
    .sms-rcf-img-wrap { position: relative; border-radius: 24px; overflow: hidden; aspect-ratio: 4/3; background: linear-gradient(135deg, var(--primary-mid) 0%, var(--accent-light) 100%); box-shadow: var(--shadow-xl); }
    .sms-rcf-img-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .sms-rcf-img-fallback { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px; }
    .sms-rcf-img-badge { position: absolute; bottom: 20px; left: 20px; background: rgba(255,255,255,.92); backdrop-filter: blur(10px); border-radius: 14px; padding: 14px 18px; box-shadow: var(--shadow-lg); display: flex; align-items: center; gap: 12px; }
    .sms-rcf-img-badge-icon { width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .sms-rcf-img-badge-icon svg { width: 20px; height: 20px; stroke: #fff; fill: none; stroke-width: 2; }
    .sms-rcf-img-badge-text strong { display: block; font-size: 14px; font-weight: 800; color: var(--text-dark); }
    .sms-rcf-img-badge-text span { font-size: 11px; color: var(--text-muted); font-weight: 500; }
    .sms-rcf-content { display: flex; flex-direction: column; gap: 0; }

    /* PED */
    .sms-ped-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; }
    .sms-ped-grid > *:nth-child(4) { grid-column: 1/2; }
    .sms-ped-grid > *:nth-child(5) { grid-column: 2/3; }
    .sms-ped-link-card { display: flex; flex-direction: column; gap: 20px; background: #fff; border: 1.5px solid var(--border); border-radius: 16px; padding: 24px; text-decoration: none; transition: border-color .25s, box-shadow .25s, transform .25s; }
    .sms-ped-link-card:hover { border-color: var(--primary); box-shadow: var(--shadow-lg); transform: translateY(-3px); }
    .sms-ped-link-top { display: flex; align-items: center; justify-content: space-between; }
    .sms-ped-link-icon { width: 46px; height: 46px; border-radius: 12px; flex-shrink: 0; background: var(--primary-light); display: flex; align-items: center; justify-content: center; transition: background .25s; }
    .sms-ped-link-card:hover .sms-ped-link-icon { background: var(--primary); }
    .sms-ped-link-icon svg { width: 22px; height: 22px; stroke: var(--primary); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; transition: stroke .25s; }
    .sms-ped-link-card:hover .sms-ped-link-icon svg { stroke: #fff; }
    .sms-ped-link-arr { width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0; border: 1.5px solid var(--border); display: flex; align-items: center; justify-content: center; transition: all .25s; }
    .sms-ped-link-arr svg { width: 14px; height: 14px; stroke: var(--text-light); fill: none; stroke-width: 2.5; transition: all .25s; }
    .sms-ped-link-card:hover .sms-ped-link-arr { background: var(--primary); border-color: var(--primary); transform: rotate(45deg); }
    .sms-ped-link-card:hover .sms-ped-link-arr svg { stroke: #fff; }
    .sms-ped-link-tag { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: var(--text-muted); margin-bottom: 6px; }
    .sms-ped-link-title { font-size: 14px; font-weight: 700; color: var(--text-dark); margin: 0; line-height: 1.45; transition: color .25s; }
    .sms-ped-link-card:hover .sms-ped-link-title { color: var(--primary); }

    /* NEWS */
    .sms-news-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; }
    .sms-news-card { background: #fff; border: 1.5px solid var(--border); border-radius: 18px; overflow: hidden; display: flex; flex-direction: column; text-decoration: none; transition: border-color .25s, box-shadow .25s, transform .25s; }
    .sms-news-card:hover { border-color: var(--primary); box-shadow: var(--shadow-lg); transform: translateY(-4px); }
    .sms-news-thumb { width: 100%; height: 180px; object-fit: cover; display: block; flex-shrink: 0; }
    .sms-news-thumb-placeholder { height: 180px; background: linear-gradient(135deg, var(--primary-light), var(--accent-light)); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .sms-news-img-icon { width: 52px; height: 52px; border-radius: 14px; background: #fff; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow); }
    .sms-news-img-icon svg { width: 26px; height: 26px; stroke: var(--primary); fill: none; stroke-width: 1.8; }
    .sms-news-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
    .sms-news-title { font-size: 14px; font-weight: 700; line-height: 1.45; color: var(--text-dark); margin-bottom: 8px; }
    .sms-news-excerpt { font-size: 13px; color: var(--text-muted); line-height: 1.65; margin-bottom: 0; flex: 1; }

    /* CONTACT */
    .sms-con-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; }
    .sms-con-card { background: #fff; border: 1.5px solid var(--border); border-radius: 20px; padding: 28px 24px; display: flex; flex-direction: column; align-items: flex-start; gap: 16px; transition: border-color .25s, box-shadow .25s, transform .25s; }
    .sms-con-card:hover { border-color: var(--primary); box-shadow: var(--shadow-lg); transform: translateY(-4px); }
    .sms-con-card-icon { width: 52px; height: 52px; border-radius: 14px; background: var(--primary-light); display: flex; align-items: center; justify-content: center; transition: background .25s; }
    .sms-con-card:hover .sms-con-card-icon { background: var(--primary); }
    .sms-con-card-icon svg { width: 24px; height: 24px; stroke: var(--primary); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; transition: stroke .25s; }
    .sms-con-card:hover .sms-con-card-icon svg { stroke: #fff; }
    .sms-con-card-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: var(--text-muted); margin-bottom: 5px; }
    .sms-con-card-value { font-size: 15px; font-weight: 700; color: var(--text-dark); margin: 0; line-height: 1.5; }
    .sms-con-card-sub { font-size: 12px; color: var(--text-muted); margin: 4px 0 0; }

    /* REPORT */
    .sms-report-wrap { display: grid; grid-template-columns: 1fr 1.4fr; gap: 72px; align-items: start; }
    .sms-report-info { position: sticky; top: 100px; }
    .sms-report-info-list { display: flex; flex-direction: column; gap: 16px; margin-top: 32px; }
    .sms-report-info-item { display: flex; align-items: flex-start; gap: 14px; padding: 16px; background: #fff; border: 1.5px solid var(--border); border-radius: 14px; }
    .sms-report-info-item-icon { width: 38px; height: 38px; border-radius: 10px; background: var(--primary-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .sms-report-info-item-icon svg { width: 18px; height: 18px; stroke: var(--primary); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .sms-report-info-item-text strong { display: block; font-size: 13px; font-weight: 700; color: var(--text-dark); margin-bottom: 3px; }
    .sms-report-info-item-text span { font-size: 12px; color: var(--text-muted); line-height: 1.6; }
    .sms-report-form-card { background: #fff; border: 1.5px solid var(--border); border-radius: 24px; padding: 40px; box-shadow: var(--shadow); }

    /* FORM */
    .sms-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .sms-form-group { display: flex; flex-direction: column; gap: 7px; margin-bottom: 20px; }
    .sms-form-group:last-child { margin-bottom: 0; }
    .sms-form-label { font-size: 13px; font-weight: 700; color: var(--text-dark); }
    .sms-form-label span { color: #EF4444; margin-left: 2px; }
    .sms-form-control { width: 100%; padding: 11px 14px; border: 1.5px solid var(--border); border-radius: 10px; font-size: 14px; color: var(--text-dark); background: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; transition: border-color .2s, box-shadow .2s; outline: none; box-sizing: border-box; }
    .sms-form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,.1); background: #fff; }
    .sms-form-control.is-invalid { border-color: #EF4444; }
    .sms-form-control.is-invalid:focus { box-shadow: 0 0 0 3px rgba(239,68,68,.1); }
    .sms-form-error { font-size: 12px; color: #EF4444; font-weight: 500; }
    .upload-hint { font-size: 12px; margin-bottom: 5px; display: block; }
    .upload-wrapper { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; background: #F8FAFF; font-size: 14px; color: #64748B; font-weight: 500; }
    .upload-btn { display: inline-flex; align-items: center; gap: 6px; background: #2563EB; color: #fff; padding: 6px 14px; border-radius: 7px; font-size: 13px; font-weight: 600; white-space: nowrap; flex-shrink: 0; border: none; cursor: pointer; }
    .upload-filename { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .upload-input { position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none; }

    /* SEVERITY */
    .sms-severity-grid { display: grid; grid-template-columns: repeat(5,1fr); gap: 10px; }
    .sms-severity-opt { position: relative; }
    .sms-severity-opt input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .sms-severity-label { display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 12px 8px; border: 1.5px solid var(--border); border-radius: 12px; cursor: pointer; transition: all .2s; font-size: 12px; font-weight: 700; color: var(--text-muted); text-align: center; }
    .sms-severity-label:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
    .sms-severity-dot { width: 10px; height: 10px; border-radius: 50%; }
    .sms-severity-opt input:checked + .sms-severity-label { border-color: var(--primary); background: var(--primary-light); color: var(--primary); box-shadow: 0 0 0 2px rgba(37,99,235,.15); }
    .sms-severity-dot-informational { background: #3B82F6; }
    .sms-severity-dot-low { background: #22C55E; }
    .sms-severity-dot-medium { background: #F59E0B; }
    .sms-severity-dot-high { background: #EF4444; }
    .sms-severity-dot-critical { background: #7C3AED; }

    /* ALERT */
    .sms-alert-success { background: #ECFDF5; border: 1.5px solid #6EE7B7; border-radius: 14px; padding: 18px 22px; display: flex; align-items: flex-start; gap: 14px; margin-bottom: 28px; }
    .sms-alert-success-icon { width: 36px; height: 36px; border-radius: 50%; background: #D1FAE5; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .sms-alert-success-icon svg { width: 18px; height: 18px; stroke: #059669; fill: none; stroke-width: 2.5; }
    .sms-alert-success-text strong { display: block; font-size: 14px; font-weight: 700; color: #065F46; }
    .sms-alert-success-text span { font-size: 13px; color: #047857; }

    /* RESPONSIVE */
    @media (min-width: 992px) {
        .sms-nav-list { display: flex !important; }
        .sms-btn-login { display: inline-flex !important; align-items: center; justify-content: center; }
        .sms-hamburger { display: none; }
    }

    @media (max-width: 1024px) {
        .sms-news-grid { grid-template-columns: repeat(2,1fr); }
        .sms-rcf-layout { grid-template-columns: 1fr; }
        .sms-con-grid { grid-template-columns: 1fr 1fr; }
        .sms-ped-grid { grid-template-columns: 1fr 1fr; }
        .sms-ped-grid > *:nth-child(4), .sms-ped-grid > *:nth-child(5) { grid-column: auto; }
        .sms-report-wrap { grid-template-columns: 1fr; gap: 40px; }
        .sms-report-info { position: static; }
        .sms-slide-content { padding: 0 32px; }
        .sms-slider-controls { left: 32px; }
        .sms-slider-arrows { right: 32px; }
    }

    @media (max-width: 768px) {
        .sms-section, .sms-section-w { padding: 60px 0; }
        .sms-hero-slider { height: 92vh; min-height: 500px; }
        .sms-slide-content { padding: 0 20px; max-width: 100%; }
        .sms-slide-title { font-size: clamp(26px,7vw,40px); }
        .sms-slider-controls { left: 20px; bottom: 28px; }
        .sms-slider-arrows { right: 20px; bottom: 24px; }
        .sms-news-grid { grid-template-columns: 1fr; gap: 16px; }
        .sms-con-grid { grid-template-columns: 1fr; }
        .sms-ped-grid { grid-template-columns: 1fr; }
        .sms-ped-grid > *:nth-child(4), .sms-ped-grid > *:nth-child(5) { grid-column: auto; }
        .container { padding: 0 20px; }
        .sms-form-row { grid-template-columns: 1fr; }
        .sms-severity-grid { grid-template-columns: repeat(2,1fr); }
        .sms-report-form-card { padding: 24px; }
        .sms-news-thumb, .sms-news-thumb-placeholder { height: 200px; }
        .sms-footer-inner { grid-template-columns: 1fr; gap: 28px; padding: 0 20px; }
        .sms-footer-bottom { padding: 20px 20px 0; }
        .sms-nav-inner { padding: 0 20px; }
    }

    @media (max-width: 480px) {
        .sms-news-grid { grid-template-columns: 1fr; }
        .sms-severity-grid { grid-template-columns: repeat(3,1fr); }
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
            <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ request()->is('/') ? '#tentang' : '/#tentang' }}">Tentang</a></li>
            <li><a href="{{ request()->is('/') ? '#rcf' : '/#rcf' }}">RCF-2350</a></li>
            <li><a href="{{ request()->is('/') ? '#pedoman' : '/#pedoman' }}">Panduan Pedoman Teknis</a></li>
            <li><a href="{{ request()->is('/') ? '#berita' : '/#berita' }}" class="{{ request()->routeIs('news.*') ? 'active' : '' }}">Berita</a></li>
            <li><a href="{{ request()->is('/') ? '#hubungi' : '/#hubungi' }}">Hubungi Kami</a></li>
            <li><a href="{{ request()->is('/') ? '#laporan' : '/#laporan' }}">Laporkan Kerentanan</a></li>
        </ul>
        
        <button class="sms-hamburger" id="smsHbg" onclick="smsToggle()" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<div class="sms-mobile-nav" id="smsMM">
    <a href="/" onclick="smsClose()">Beranda</a>
    <a href="{{ request()->is('/') ? '#tentang' : '/#tentang' }}" onclick="smsClose()">Tentang</a>
    <a href="{{ request()->is('/') ? '#rcf' : '/#rcf' }}" onclick="smsClose()">RCF-2350</a>
    <a href="{{ request()->is('/') ? '#pedoman' : '/#pedoman' }}" onclick="smsClose()">Panduan Pedoman Teknis</a>
    <a href="{{ request()->is('/') ? '#berita' : '/#berita' }}" onclick="smsClose()">Berita</a>
    <a href="{{ request()->is('/') ? '#hubungi' : '/#hubungi' }}" onclick="smsClose()">Hubungi Kami</a>
    <a href="{{ request()->is('/') ? '#laporan' : '/#laporan' }}" onclick="smsClose()">Laporkan Kerentanan</a>
    @guest
        <a href="{{ route('login') }}" onclick="smsClose()" class="sms-mobile-login">Login</a>
    @endguest
    @auth
        <a href="{{ route('admin.dashboard') }}" onclick="smsClose()" class="sms-mobile-login">Dashboard</a>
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
                <li><a href="https://puslit.mkri.id/" target="_blank">Pusat Penelitian Pengkajian Perkara dan Pengelolaan Pustaka</a></li>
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
    window.addEventListener('scroll', function() {
        document.getElementById('smsNav').classList.toggle('scrolled', window.scrollY > 20);
    });

    function smsToggle() {
        const menu = document.getElementById('smsMM');
        const btn = document.getElementById('smsHbg');
        menu.classList.toggle('open');
        btn.classList.toggle('open');
    }

    function smsClose() {
        document.getElementById('smsMM').classList.remove('open');
        document.getElementById('smsHbg').classList.remove('open');
    }

    document.querySelectorAll('a[href^="#"]').forEach(function(a) {
        a.addEventListener('click', function(e) {
            var t = document.querySelector(a.getAttribute('href'));
            if (t) {
                e.preventDefault();
                t.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
</script>
@stack('js')
</body>
</html>