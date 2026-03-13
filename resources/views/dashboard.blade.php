@extends('layouts.public')

@section('title', 'Dashboard — MK-CSIRT')

@push('css')
@include('layouts.partials.admin-styles')
<style>
.db-hero {
    background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 60%, #1D4ED8 100%);
    border-radius: 24px;
    padding: 40px 48px;
    margin-bottom: 32px;
    position: relative;
    overflow: hidden;
}

.db-hero::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -60px;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background: rgba(255,255,255,.04);
    pointer-events: none;
}

.db-hero::after {
    content: '';
    position: absolute;
    bottom: -80px;
    right: 120px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,.03);
    pointer-events: none;
}

.db-hero-inner {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
}

.db-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #93C5FD;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.db-hero-tag::before {
    content: '';
    width: 16px;
    height: 2px;
    background: #93C5FD;
    border-radius: 2px;
}

.db-hero-title {
    font-size: clamp(22px, 3vw, 32px);
    font-weight: 800;
    color: #fff;
    line-height: 1.2;
    letter-spacing: -.5px;
    margin-bottom: 8px;
}

.db-hero-title span { color: #93C5FD; }

.db-hero-desc {
    font-size: 14px;
    color: rgba(255,255,255,.6);
    line-height: 1.6;
}

.db-hero-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 16px;
    flex-shrink: 0;
}

.db-hero-time { text-align: right; }

.db-hero-time-val {
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 800;
    color: #fff;
    letter-spacing: -1px;
    line-height: 1;
}

.db-hero-time-date {
    font-size: 13px;
    color: rgba(255,255,255,.5);
    margin-top: 6px;
    font-weight: 500;
}

.db-logout-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    background: rgba(255,255,255,.1);
    border: 1.5px solid rgba(255,255,255,.2);
    color: rgba(255,255,255,.85);
    font-size: 13px;
    font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif;
    cursor: pointer;
    transition: all .25s;
    text-decoration: none;
}

.db-logout-btn:hover {
    background: rgba(239,68,68,.25);
    border-color: rgba(239,68,68,.5);
    color: #FCA5A5;
}

.db-logout-btn svg {
    width: 15px;
    height: 15px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.db-stat-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.db-stat-card {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: 20px;
    padding: 24px;
    display: flex;
    align-items: flex-start;
    gap: 16px;
    transition: border-color .25s, box-shadow .25s, transform .25s;
    text-decoration: none;
}

.db-stat-card:hover {
    border-color: var(--primary);
    box-shadow: var(--shadow-lg);
    transform: translateY(-3px);
}

.db-stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.db-stat-icon svg {
    width: 22px;
    height: 22px;
    stroke: #fff;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.db-stat-value {
    font-size: 36px;
    font-weight: 800;
    color: var(--text-dark);
    line-height: 1;
    letter-spacing: -1px;
}

.db-stat-label {
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 600;
    margin-top: 5px;
}

.db-stat-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    color: var(--primary);
    font-weight: 700;
    margin-top: 10px;
    transition: gap .2s;
}

.db-stat-card:hover .db-stat-link { gap: 8px; }

.db-stat-link svg {
    width: 12px;
    height: 12px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.db-quick-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 12px;
    text-decoration: none;
    border: 1.5px solid var(--border);
    background: #fff;
    transition: all .25s;
    margin-bottom: 10px;
    width: 100%;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.db-quick-btn:last-child { margin-bottom: 0; }

.db-quick-btn:hover {
    border-color: var(--primary);
    background: var(--primary-light);
    transform: translateX(4px);
    box-shadow: var(--shadow);
}

.db-quick-btn-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.db-quick-btn-icon svg {
    width: 17px;
    height: 17px;
    stroke: #fff;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.db-quick-btn-text { flex: 1; text-align: left; }

.db-quick-btn-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--text-dark);
    display: block;
    transition: color .25s;
}

.db-quick-btn:hover .db-quick-btn-title { color: var(--primary); }

.db-quick-btn-sub {
    font-size: 11px;
    color: var(--text-muted);
    font-weight: 500;
}

.db-quick-btn-arr {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1.5px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .25s;
    flex-shrink: 0;
}

.db-quick-btn-arr svg {
    width: 12px;
    height: 12px;
    stroke: var(--text-light);
    fill: none;
    stroke-width: 2.5;
    transition: stroke .25s;
}

.db-quick-btn:hover .db-quick-btn-arr { background: var(--primary); border-color: var(--primary); }
.db-quick-btn:hover .db-quick-btn-arr svg { stroke: #fff; }

@media (max-width: 768px) {
    .db-hero { padding: 28px 24px; }
    .db-hero-inner { flex-direction: column; align-items: flex-start; }
    .db-hero-right { align-items: flex-start; }
    .db-hero-time { text-align: left; }
    .db-stat-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="adm-wrap">
    <div class="adm-container">

        <div class="db-hero adm-reveal">
            <div class="db-hero-inner">
                <div>
                    <div class="db-hero-tag">Admin Panel</div>
                    <h1 class="db-hero-title">Selamat datang, <span>{{ auth()->user()->name ?? 'Admin' }}</span></h1>
                    <p class="db-hero-desc">Panel kontrol MK-CSIRT — Mahkamah Konstitusi Republik Indonesia.</p>
                </div>
                <div class="db-hero-right">
                    <div class="db-hero-time">
                        <div class="db-hero-time-val" id="liveClock">--:--</div>
                        <div class="db-hero-time-date" id="liveDate">--</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="db-logout-btn">
                            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="db-stat-grid adm-reveal">
            <a href="{{ route('admin.news.index') }}" class="db-stat-card">
                <div class="db-stat-icon" style="background: linear-gradient(135deg, #2563EB, #0EA5E9);">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <div>
                    <div class="db-stat-value">{{ $totalNews }}</div>
                    <div class="db-stat-label">Total Berita</div>
                    <span class="db-stat-link">
                        Kelola berita
                        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </a>

            <a href="{{ route('admin.pedoman-teknis.index') }}" class="db-stat-card">
                <div class="db-stat-icon" style="background: linear-gradient(135deg, #10B981, #059669);">
                    <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <div>
                    <div class="db-stat-value">{{ $totalPedoman }}</div>
                    <div class="db-stat-label">Pedoman Teknis</div>
                    <span class="db-stat-link">
                        Kelola pedoman
                        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="db-stat-card">
                <div class="db-stat-icon" style="background: linear-gradient(135deg, #8B5CF6, #7C3AED);">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div>
                    <div class="db-stat-value">{{ $totalUsers }}</div>
                    <div class="db-stat-label">Pengguna</div>
                    <span class="db-stat-link">
                        Kelola pengguna
                        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </a>
        </div>

        <div class="adm-reveal">
            <div class="adm-card">
                <div class="adm-card-header">
                    <div class="adm-card-header-left">
                        <div class="adm-card-header-icon">
                            <svg viewBox="0 0 24 24"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
                        </div>
                        <span class="adm-card-title">Aksi Cepat</span>
                    </div>
                </div>
                <div class="adm-card-body">
                    <a href="{{ route('admin.news.create') }}" class="db-quick-btn">
                        <div class="db-quick-btn-icon" style="background: linear-gradient(135deg, #2563EB, #0EA5E9);">
                            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        </div>
                        <div class="db-quick-btn-text">
                            <span class="db-quick-btn-title">Tambah Berita Baru</span>
                            <span class="db-quick-btn-sub">Publikasikan artikel terkini</span>
                        </div>
                        <div class="db-quick-btn-arr">
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                    <a href="{{ route('admin.pedoman-teknis.create') }}" class="db-quick-btn">
                        <div class="db-quick-btn-icon" style="background: linear-gradient(135deg, #10B981, #059669);">
                            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        </div>
                        <div class="db-quick-btn-text">
                            <span class="db-quick-btn-title">Tambah Pedoman Teknis</span>
                            <span class="db-quick-btn-sub">Upload dokumen panduan baru</span>
                        </div>
                        <div class="db-quick-btn-arr">
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="db-quick-btn">
                        <div class="db-quick-btn-icon" style="background: linear-gradient(135deg, #8B5CF6, #7C3AED);">
                            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        </div>
                        <div class="db-quick-btn-text">
                            <span class="db-quick-btn-title">Tambah Pengguna</span>
                            <span class="db-quick-btn-sub">Daftarkan akun admin baru</span>
                        </div>
                        <div class="db-quick-btn-arr">
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="db-quick-btn">
                        <div class="db-quick-btn-icon" style="background: linear-gradient(135deg, #F59E0B, #D97706);">
                            <svg viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </div>
                        <div class="db-quick-btn-text">
                            <span class="db-quick-btn-title">Lihat Website</span>
                            <span class="db-quick-btn-sub">Buka landing page publik</span>
                        </div>
                        <div class="db-quick-btn-arr">
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('js')
<script>
function updateClock() {
    var now = new Date();
    var h = String(now.getHours()).padStart(2, '0');
    var m = String(now.getMinutes()).padStart(2, '0');
    var s = String(now.getSeconds()).padStart(2, '0');
    document.getElementById('liveClock').textContent = h + ':' + m + ':' + s;
    var days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    var months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
    document.getElementById('liveDate').textContent = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();
}
updateClock();
setInterval(updateClock, 1000);

window.addEventListener('scroll', function() {
    document.querySelectorAll('.adm-reveal').forEach(function(el) {
        if (el.getBoundingClientRect().top < window.innerHeight - 60) el.classList.add('on');
    });
});
window.dispatchEvent(new Event('scroll'));
</script>
@endpush