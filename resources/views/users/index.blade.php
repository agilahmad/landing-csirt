@extends('layouts.public')

@section('title', 'Manajemen Pengguna — MK-CSIRT')

@push('css')
@include('layouts.partials.admin-styles')
<style>
.ni-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 28px;
}

/* ── Search bar ── */
.usr-search-wrap {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 12px;
}

.usr-search-field {
    position: relative;
    flex: 1;
}

.usr-search-field svg {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 15px;
    height: 15px;
    stroke: var(--text-light);
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
    pointer-events: none;
    transition: stroke .2s;
}

.usr-search-field:focus-within svg { stroke: var(--primary); }

.usr-search-input {
    width: 100%;
    padding: 9px 14px 9px 38px;
    border: 1.5px solid var(--border);
    border-radius: 9px;
    font-size: 13px;
    color: var(--text-dark);
    background: var(--bg);
    font-family: 'Plus Jakarta Sans', sans-serif;
    outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
}

.usr-search-input::placeholder { color: var(--text-light); }

.usr-search-input:focus {
    border-color: var(--primary);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

.usr-count-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: var(--primary-light);
    color: var(--primary);
    font-size: 12px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 8px;
    white-space: nowrap;
    flex-shrink: 0;
}

/* ── List ── */
.usr-list { display: flex; flex-direction: column; }

.usr-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 24px;
    border-bottom: 1px solid var(--border);
    transition: background .2s;
}

.usr-item:last-child { border-bottom: none; }
.usr-item:hover { background: var(--bg); }
.usr-item[style*="display:none"] + .usr-item { border-top: none; }

.usr-num {
    width: 28px;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-light);
    flex-shrink: 0;
    text-align: center;
}

.usr-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), #0EA5E9);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-weight: 800;
    color: #fff;
    flex-shrink: 0;
    letter-spacing: -.5px;
}

.usr-info { flex: 1; min-width: 0; }

.usr-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-dark);
    display: flex;
    align-items: center;
    gap: 6px;
    line-height: 1.3;
}

.usr-you {
    font-size: 10px;
    color: var(--primary);
    font-weight: 700;
    background: var(--primary-light);
    padding: 1px 7px;
    border-radius: 4px;
}

.usr-email {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.usr-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.usr-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
}

.usr-badge-purple { background: #F5F3FF; color: #7C3AED; }
.usr-badge-blue   { background: #EFF6FF; color: #2563EB; }

.usr-date {
    font-size: 11px;
    color: var(--text-light);
    font-weight: 600;
    white-space: nowrap;
}

/* ── Actions — fixed width so all rows align ── */
.usr-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    /* total width = edit btn (~82px) + gap (8px) + del btn (34px) = ~124px */
    width: 124px;
    justify-content: flex-end;
}

.usr-btn-edit {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    color: var(--text-mid);
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    border: 1.5px solid var(--border);
    transition: all .2s;
    font-family: 'Plus Jakarta Sans', sans-serif;
    white-space: nowrap;
}

.usr-btn-edit:hover {
    border-color: var(--primary);
    color: var(--primary);
    background: var(--primary-light);
}

.usr-btn-edit svg {
    width: 13px;
    height: 13px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.usr-btn-del {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    background: #FEF2F2;
    color: var(--red);
    border-radius: 8px;
    border: 1.5px solid #FECACA;
    cursor: pointer;
    transition: all .2s;
    font-family: 'Plus Jakarta Sans', sans-serif;
    flex-shrink: 0;
}

.usr-btn-del:hover { background: var(--red); color: #fff; border-color: var(--red); }

.usr-btn-del svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* Spacer — same size as delete button, invisible, keeps row aligned */
.usr-btn-spacer {
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    visibility: hidden;
    pointer-events: none;
}

/* ── Empty / no result states ── */
.usr-empty {
    text-align: center;
    padding: 64px 20px;
}

.usr-empty-icon {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    background: var(--primary-light);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}

.usr-empty-icon svg {
    width: 28px;
    height: 28px;
    stroke: var(--primary);
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.usr-empty-title { font-size: 16px; font-weight: 800; color: var(--text-dark); margin-bottom: 6px; }
.usr-empty-desc  { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; }

.usr-no-result {
    display: none;
    text-align: center;
    padding: 48px 20px;
}

.usr-no-result-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: var(--bg);
    border: 1.5px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
}

.usr-no-result-icon svg {
    width: 22px;
    height: 22px;
    stroke: var(--text-light);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.usr-no-result-title { font-size: 14px; font-weight: 700; color: var(--text-mid); margin-bottom: 4px; }
.usr-no-result-desc  { font-size: 13px; color: var(--text-muted); }

/* ── Pagination ── */
.usr-pagination {
    padding: 18px 24px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
}

.usr-pagination .pagination { display: flex; align-items: center; gap: 4px; list-style: none; margin: 0; padding: 0; }

.usr-pagination .page-item .page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 10px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-mid);
    border: 1.5px solid var(--border);
    background: #fff;
    text-decoration: none;
    transition: all .2s;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.usr-pagination .page-item.active .page-link   { background: var(--primary); color: #fff; border-color: var(--primary); }
.usr-pagination .page-item .page-link:hover     { border-color: var(--primary); color: var(--primary); }
.usr-pagination .page-item.disabled .page-link  { opacity: .4; cursor: not-allowed; }

@media (max-width: 768px) {
    .ni-header { flex-direction: column; align-items: flex-start; }
    .usr-item { flex-wrap: wrap; gap: 10px; }
    .usr-num, .usr-date { display: none; }
    .usr-actions { width: auto; }
}
</style>
@endpush

@section('content')
<div class="adm-wrap">
    <div class="adm-container">

        <div class="adm-breadcrumb adm-reveal">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            <span>Manajemen Pengguna</span>
        </div>

        @if (session('success'))
        <div class="adm-alert adm-alert-success adm-reveal">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="ni-header adm-reveal">
            <div>
                <div class="adm-section-tag">Manajemen Pengguna</div>
                <h1 class="adm-page-title">Daftar Pengguna</h1>
                <p class="adm-page-desc">Kelola akun pengguna sistem MK-CSIRT.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="adm-btn-primary">
                <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Pengguna
            </a>
        </div>

        <div class="adm-card adm-reveal">

            @if ($users->count() > 0)

            {{-- Search bar --}}
            <div class="usr-search-wrap">
                <div class="usr-search-field">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    <input
                        type="text"
                        id="usrSearch"
                        class="usr-search-input"
                        placeholder="Cari nama pengguna..."
                        oninput="filterUsers()"
                        autocomplete="off"
                    >
                </div>
                <div class="usr-count-badge" id="usrCount">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    {{ $users->total() }} pengguna
                </div>
            </div>

            <div class="usr-list" id="usrList">
                @foreach ($users as $user)
                <div class="usr-item" data-name="{{ strtolower($user->name) }}">
                    <div class="usr-num">{{ $loop->iteration }}</div>

                    <div class="usr-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>

                    <div class="usr-info">
                        <div class="usr-name">
                            {{ $user->name }}
                            @if ($user->id === auth()->id())
                            <span class="usr-you">Anda</span>
                            @endif
                        </div>
                        <div class="usr-email">{{ $user->email }}</div>
                    </div>

                    <div class="usr-meta">
                        @if ($user->isAdmin())
                            <span class="usr-badge usr-badge-purple">Admin</span>
                        @else
                            <span class="usr-badge usr-badge-blue">User</span>
                        @endif
                        <span class="usr-date">{{ $user->created_at->format('d M Y') }}</span>
                    </div>

                    <div class="usr-actions">
                        <a href="{{ route('admin.users.edit', $user) }}" class="usr-btn-edit">
                            <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit
                        </a>

                        @if ($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna {{ addslashes($user->name) }}? Tindakan tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="usr-btn-del">
                                <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                            </button>
                        </form>
                        @else
                        {{-- Spacer — keeps row aligned when delete button is absent --}}
                        <div class="usr-btn-spacer"></div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            {{-- No search result state --}}
            <div class="usr-no-result" id="usrNoResult">
                <div class="usr-no-result-icon">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                </div>
                <div class="usr-no-result-title">Pengguna tidak ditemukan</div>
                <p class="usr-no-result-desc">Coba kata kunci yang berbeda.</p>
            </div>

            @if ($users->hasPages())
            <div class="usr-pagination">
                {{ $users->links() }}
            </div>
            @endif

            @else
            <div class="usr-empty">
                <div class="usr-empty-icon">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
                <div class="usr-empty-title">Belum ada pengguna</div>
                <p class="usr-empty-desc">Mulai tambahkan pengguna pertama untuk sistem.</p>
                <a href="{{ route('admin.users.create') }}" class="adm-btn-primary">
                    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Pengguna Pertama
                </a>
            </div>
            @endif

        </div>

    </div>
</div>
@endsection

@push('js')
<script>
function filterUsers() {
    var query = document.getElementById('usrSearch').value.toLowerCase().trim();
    var items = document.querySelectorAll('#usrList .usr-item');
    var visible = 0;

    items.forEach(function(item) {
        var name = item.getAttribute('data-name') || '';
        var match = name.indexOf(query) !== -1;
        item.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    var countEl = document.getElementById('usrCount');
    countEl.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>'
        + visible + ' pengguna';

    document.getElementById('usrNoResult').style.display = visible === 0 ? 'block' : 'none';
}

window.addEventListener('scroll', function() {
    document.querySelectorAll('.adm-reveal').forEach(function(el) {
        if (el.getBoundingClientRect().top < window.innerHeight - 60) el.classList.add('on');
    });
});
window.dispatchEvent(new Event('scroll'));
</script>
@endpush