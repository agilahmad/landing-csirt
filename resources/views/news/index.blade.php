@extends('layouts.public')

@section('title', 'Manajemen Berita — MK-CSIRT')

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

.ni-news-list { display: flex; flex-direction: column; }

.ni-news-item {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 18px 24px;
    border-bottom: 1px solid var(--border);
    transition: background .2s;
}

.ni-news-item:last-child { border-bottom: none; }
.ni-news-item:hover { background: var(--bg); }

.ni-news-num {
    width: 28px;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-light);
    flex-shrink: 0;
    text-align: center;
}

.ni-news-thumb {
    width: 72px;
    height: 54px;
    border-radius: 10px;
    object-fit: cover;
    flex-shrink: 0;
    border: 1px solid var(--border);
    display: block;
}

.ni-news-thumb-placeholder {
    width: 72px;
    height: 54px;
    border-radius: 10px;
    background: var(--primary-light);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid var(--border);
}

.ni-news-thumb-placeholder svg {
    width: 22px;
    height: 22px;
    stroke: var(--primary);
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.ni-news-info { flex: 1; min-width: 0; }

.ni-news-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-dark);
    line-height: 1.4;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.ni-news-excerpt {
    font-size: 12px;
    color: var(--text-muted);
    line-height: 1.5;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.ni-news-meta {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
}

.ni-news-date {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    color: var(--text-light);
    font-weight: 600;
}

.ni-news-date svg {
    width: 11px;
    height: 11px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.ni-news-slug {
    display: inline-flex;
    align-items: center;
    background: var(--primary-light);
    color: var(--primary);
    padding: 2px 8px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
    font-family: monospace;
    max-width: 180px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.ni-news-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.ni-btn-edit {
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

.ni-btn-edit:hover {
    border-color: var(--primary);
    color: var(--primary);
    background: var(--primary-light);
}

.ni-btn-edit svg {
    width: 13px;
    height: 13px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.ni-btn-del {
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

.ni-btn-del:hover {
    background: var(--red);
    color: #fff;
    border-color: var(--red);
}

.ni-btn-del svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.ni-empty {
    text-align: center;
    padding: 64px 20px;
}

.ni-empty-icon {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    background: var(--primary-light);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}

.ni-empty-icon svg {
    width: 28px;
    height: 28px;
    stroke: var(--primary);
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.ni-empty-title {
    font-size: 16px;
    font-weight: 800;
    color: var(--text-dark);
    margin-bottom: 6px;
}

.ni-empty-desc {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 20px;
}

.ni-pagination {
    padding: 18px 24px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
}

.ni-pagination .pagination {
    display: flex;
    align-items: center;
    gap: 4px;
    list-style: none;
    margin: 0;
    padding: 0;
}

.ni-pagination .page-item .page-link {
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

.ni-pagination .page-item.active .page-link {
    background: var(--primary);
    color: #fff;
    border-color: var(--primary);
}

.ni-pagination .page-item .page-link:hover {
    border-color: var(--primary);
    color: var(--primary);
}

.ni-pagination .page-item.disabled .page-link {
    opacity: .4;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .ni-header { flex-direction: column; align-items: flex-start; }
    .ni-news-item { flex-wrap: wrap; gap: 12px; }
    .ni-news-num { display: none; }
    .ni-news-slug { display: none; }
    .ni-news-actions { width: 100%; justify-content: flex-end; }
}
</style>
@endpush

@section('content')
<div class="adm-wrap">
    <div class="adm-container">

        <div class="adm-breadcrumb adm-reveal">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            <span>Manajemen Berita</span>
        </div>

        @if (session('success'))
        <div class="adm-alert adm-alert-success adm-reveal">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="ni-header adm-reveal">
            <div>
                <div class="adm-section-tag">Manajemen Berita</div>
                <h1 class="adm-page-title">Daftar Berita</h1>
                <p class="adm-page-desc">Kelola seluruh artikel dan berita yang ditampilkan di halaman utama.</p>
            </div>
            <a href="{{ route('admin.news.create') }}" class="adm-btn-primary">
                <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Berita
            </a>
        </div>

        <div class="ni-toolbar adm-reveal">
            <div class="ni-search-wrap">
                <svg class="ni-search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" class="ni-search-input" placeholder="Cari judul berita..." id="searchInput" oninput="filterNews()">
            </div>
            <div class="ni-count-badge">
                <span id="visibleCount">{{ $news->total() }}</span> berita
            </div>
        </div>

        <div class="adm-card adm-reveal">
            @if ($news->count() > 0)
            <div class="ni-news-list" id="newsList">
                @foreach ($news as $item)
                <div class="ni-news-item" data-title="{{ strtolower($item->title) }}">
                    <div class="ni-news-num">{{ $loop->iteration }}</div>

                    @if ($item->image)
                        <img class="ni-news-thumb" src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}">
                    @else
                        <div class="ni-news-thumb-placeholder">
                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </div>
                    @endif

                    <div class="ni-news-info">
                        <div class="ni-news-title">{{ $item->title }}</div>
                        <div class="ni-news-excerpt">{{ Str::limit(strip_tags($item->content), 90) }}</div>
                        <div class="ni-news-meta">
                            <span class="ni-news-date">
                                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                {{ $item->created_at->format('d M Y') }}
                            </span>
                            <span class="ni-news-slug">{{ $item->slug }}</span>
                        </div>
                    </div>

                    <div class="ni-news-actions">
                        <a href="{{ route('admin.news.edit', $item) }}" class="ni-btn-edit">
                            <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini? Tindakan tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ni-btn-del">
                                <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            @if ($news->hasPages())
            <div class="ni-pagination">
                {{ $news->links() }}
            </div>
            @endif

            @else
            <div class="ni-empty">
                <div class="ni-empty-icon">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <div class="ni-empty-title">Belum ada berita</div>
                <p class="ni-empty-desc">Mulai tambahkan berita pertama untuk ditampilkan di landing page.</p>
                <a href="{{ route('admin.news.create') }}" class="adm-btn-primary">
                    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Berita Pertama
                </a>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('js')
<script>
function filterNews() {
    var q = document.getElementById('searchInput').value.toLowerCase();
    var items = document.querySelectorAll('.ni-news-item');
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