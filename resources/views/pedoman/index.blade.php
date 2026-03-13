@extends('layouts.public')

@section('title', 'Manajemen Pedoman Teknis — MK-CSIRT')

@push('css')
@include('layouts.partials.admin-styles')
<style>
.ni-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 32px;
}

.ni-toolbar {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.ni-search-wrap {
    position: relative;
    flex: 1;
    min-width: 220px;
}

.ni-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 16px;
    height: 16px;
    stroke: var(--text-light);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    pointer-events: none;
}

.ni-search-input {
    width: 100%;
    padding: 10px 14px 10px 42px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 13px;
    color: var(--text-dark);
    background: #fff;
    font-family: 'Plus Jakarta Sans', sans-serif;
    transition: border-color .2s, box-shadow .2s;
    outline: none;
}

.ni-search-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

.ni-search-input::placeholder { color: var(--text-light); }

.ni-count-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: 9px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-muted);
    white-space: nowrap;
    flex-shrink: 0;
}

.ni-count-badge span {
    color: var(--primary);
    font-size: 15px;
}

.pt-list { display: flex; flex-direction: column; }

.pt-item {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 18px 24px;
    border-bottom: 1px solid var(--border);
    transition: background .2s;
}

.pt-item:last-child { border-bottom: none; }
.pt-item:hover { background: var(--bg); }

.pt-num {
    width: 28px;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-light);
    flex-shrink: 0;
    text-align: center;
}

.pt-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.pt-icon svg {
    width: 20px;
    height: 20px;
    stroke: var(--primary);
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pt-info { flex: 1; min-width: 0; }

.pt-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-dark);
    line-height: 1.4;
    margin-bottom: 6px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.pt-meta {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.pt-badge {
    display: inline-flex;
    align-items: center;
    padding: 2px 9px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
}

.pt-badge-blue { background: #EFF6FF; color: #2563EB; }
.pt-badge-purple { background: #F5F3FF; color: #7C3AED; }

.pt-date {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    color: var(--text-light);
    font-weight: 600;
}

.pt-date svg {
    width: 11px;
    height: 11px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pt-file-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: all .2s;
}

.pt-file-link:hover {
    background: #059669;
    color: #fff;
    border-color: #059669;
}

.pt-file-link svg {
    width: 11px;
    height: 11px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pt-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.pt-btn-edit {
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

.pt-btn-edit:hover {
    border-color: var(--primary);
    color: var(--primary);
    background: var(--primary-light);
}

.pt-btn-edit svg {
    width: 13px;
    height: 13px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pt-btn-del {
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
}

.pt-btn-del:hover {
    background: var(--red);
    color: #fff;
    border-color: var(--red);
}

.pt-btn-del svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pt-empty {
    text-align: center;
    padding: 64px 20px;
}

.pt-empty-icon {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    background: var(--primary-light);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}

.pt-empty-icon svg {
    width: 28px;
    height: 28px;
    stroke: var(--primary);
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pt-empty-title {
    font-size: 16px;
    font-weight: 800;
    color: var(--text-dark);
    margin-bottom: 6px;
}

.pt-empty-desc {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 20px;
}

.pt-pagination {
    padding: 18px 24px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
}

.pt-pagination .pagination {
    display: flex;
    align-items: center;
    gap: 4px;
    list-style: none;
    margin: 0;
    padding: 0;
}

.pt-pagination .page-item .page-link {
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

.pt-pagination .page-item.active .page-link { background: var(--primary); color: #fff; border-color: var(--primary); }
.pt-pagination .page-item .page-link:hover { border-color: var(--primary); color: var(--primary); }
.pt-pagination .page-item.disabled .page-link { opacity: .4; cursor: not-allowed; }

@media (max-width: 768px) {
    .ni-header { flex-direction: column; align-items: flex-start; }
    .pt-item { flex-wrap: wrap; gap: 12px; }
    .pt-num { display: none; }
    .pt-actions { width: 100%; justify-content: flex-end; }
}
</style>
@endpush

@section('content')
<div class="adm-wrap">
    <div class="adm-container">

        <div class="adm-breadcrumb adm-reveal">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            <span>Pedoman Teknis</span>
        </div>

        @if (session('success'))
        <div class="adm-alert adm-alert-success adm-reveal">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="ni-header adm-reveal">
            <div>
                <div class="adm-section-tag">Pedoman Teknis</div>
                <h1 class="adm-page-title">Daftar Pedoman Teknis</h1>
                <p class="adm-page-desc">Kelola dokumen panduan teknis penanganan insiden.</p>
            </div>
            <a href="{{ route('admin.pedoman-teknis.create') }}" class="adm-btn-primary">
                <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Pedoman
            </a>
        </div>

        <div class="ni-toolbar adm-reveal">
            <div class="ni-search-wrap">
                <svg class="ni-search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" class="ni-search-input" placeholder="Cari judul pedoman..." id="searchInput" oninput="filterItems()">
            </div>
            <div class="ni-count-badge">
                <span id="visibleCount">{{ $pedomanTeknis->total() }}</span> dokumen
            </div>
        </div>

        <div class="adm-card adm-reveal">
            @if ($pedomanTeknis->count() > 0)
            <div class="pt-list" id="ptList">
                @foreach ($pedomanTeknis as $item)
                <div class="pt-item" data-title="{{ strtolower($item->title) }}">
                    <div class="pt-num">{{ $loop->iteration }}</div>

                    <div class="pt-icon">
                        @if ($item->icon)
                            <svg viewBox="0 0 24 24">{!! $item->icon !!}</svg>
                        @else
                            <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        @endif
                    </div>

                    <div class="pt-info">
                        <div class="pt-title">{{ $item->title }}</div>
                        <div class="pt-meta">
                            <span class="pt-badge pt-badge-blue">{{ $item->category }}</span>
                            <span class="pt-badge pt-badge-purple">{{ $item->platform }}</span>
                            @if ($item->file_path)
                            <a href="{{ Storage::url($item->file_path) }}" target="_blank" class="pt-file-link">
                                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                Lihat File
                            </a>
                            @endif
                            <span class="pt-date">
                                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                {{ $item->created_at->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-actions">
                        <a href="{{ route('admin.pedoman-teknis.edit', $item) }}" class="pt-btn-edit">
                            <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.pedoman-teknis.destroy', $item) }}" onsubmit="return confirm('Hapus pedoman teknis ini? Tindakan tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="pt-btn-del">
                                <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            @if ($pedomanTeknis->hasPages())
            <div class="pt-pagination">
                {{ $pedomanTeknis->links() }}
            </div>
            @endif

            @else
            <div class="pt-empty">
                <div class="pt-empty-icon">
                    <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <div class="pt-empty-title">Belum ada pedoman teknis</div>
                <p class="pt-empty-desc">Mulai tambahkan dokumen pertama untuk ditampilkan di halaman publik.</p>
                <a href="{{ route('admin.pedoman-teknis.create') }}" class="adm-btn-primary">
                    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Pedoman Pertama
                </a>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('js')
<script>
function filterItems() {
    var q = document.getElementById('searchInput').value.toLowerCase();
    var items = document.querySelectorAll('.pt-item');
    var visible = 0;
    items.forEach(function(item) {
        var title = item.getAttribute('data-title') || '';
        var show = title.includes(q);
        item.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('visibleCount').textContent = visible;
}

window.addEventListener('scroll', function() {
    document.querySelectorAll('.adm-reveal').forEach(function(el) {
        if (el.getBoundingClientRect().top < window.innerHeight - 60) el.classList.add('on');
    });
});
window.dispatchEvent(new Event('scroll'));
</script>
@endpush