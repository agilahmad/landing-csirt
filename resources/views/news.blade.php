@extends('layouts.public')

@section('title', 'Berita & Pengumuman')

@push('css')
    <style>
        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .news-card {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: border-color .25s, box-shadow .25s, transform .25s;
        }

        .news-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .news-img {
            height: 180px;
            background: linear-gradient(135deg, var(--primary-light), var(--accent-light));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .news-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .news-img-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow);
        }

        .news-img-icon svg {
            width: 26px;
            height: 26px;
            stroke: var(--primary);
            fill: none;
            stroke-width: 1.8;
        }

        .news-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .news-cat {
            font-size: 10px;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .news-title {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.45;
            color: var(--text-dark);
            margin-bottom: 8px;
            text-decoration: none;
            display: block;
            transition: color .2s;
        }

        .news-title:hover {
            color: var(--primary);
        }

        .news-excerpt {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.65;
            margin-bottom: 14px;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-meta {
            font-size: 11px;
            color: var(--text-light);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: auto;
        }

        .news-meta-dot {
            width: 3px;
            height: 3px;
            background: var(--text-light);
            border-radius: 50%;
        }

        .news-hero {
            background: linear-gradient(135deg, #0F172A 0%, #1E3A5F 100%);
            padding: 72px 0 60px;
            margin-top: 68px;
            position: relative;
            overflow: hidden;
        }

        .news-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 70% 50%, rgba(37, 99, 235, .25) 0%, transparent 65%);
        }

        .news-hero-content {
            position: relative;
            z-index: 2;
        }

        .news-hero h1 {
            font-size: clamp(28px, 4vw, 48px);
            font-weight: 800;
            color: #fff;
            letter-spacing: -.8px;
            margin-bottom: 12px;
        }

        .news-hero p {
            font-size: 15px;
            color: rgba(255, 255, 255, .7);
            line-height: 1.7;
            max-width: 480px;
        }

        .news-hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, .7);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .news-search-wrap {
            position: relative;
            max-width: 480px;
        }

        .news-search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            stroke: var(--text-muted);
            fill: none;
            stroke-width: 2;
            pointer-events: none;
        }

        .news-search-input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            background: #fff;
            color: var(--text-dark);
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .news-search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .news-search-input::placeholder {
            color: var(--text-light);
        }

        .news-result-count {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .news-result-count strong {
            color: var(--text-dark);
        }

        .news-empty {
            text-align: center;
            padding: 80px 20px;
            border: 1.5px dashed var(--border);
            border-radius: 20px;
            background: #fff;
        }

        .news-empty-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 16px;
            opacity: .25;
        }

        .news-empty-icon svg {
            width: 56px;
            height: 56px;
            stroke: var(--text-muted);
            fill: none;
            stroke-width: 1.5;
        }

        .news-empty h3 {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .news-empty p {
            font-size: 14px;
            color: var(--text-muted);
        }

        .news-pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 48px;
        }

        .news-page-btn {
            min-width: 38px;
            height: 38px;
            border-radius: 9px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid var(--border);
            background: #fff;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            transition: all .2s;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .news-page-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .news-page-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .news-page-btn.disabled {
            opacity: .4;
            pointer-events: none;
        }

        @media (max-width: 1024px) {
            .news-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 767.98px) {
            .news-hero {
                padding: 52px 0 44px;
            }

            .news-search-wrap {
                max-width: 100%;
            }

            .news-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')

    <div class="news-hero">
        <div class="container">
            <div class="news-hero-content">
                <div class="news-hero-tag">
                    <span
                        style="width:16px;height:2px;background:rgba(255,255,255,.5);border-radius:2px;display:inline-block;"></span>
                    Berita & Pengumuman
                </div>
                <h1>Update Terkini<br>MK-CSIRT</h1>
                <p>Informasi terbaru seputar kegiatan, pencapaian, dan pengumuman resmi dari Tim MK-CSIRT Mahkamah
                    Konstitusi.</p>
            </div>
        </div>
    </div>

    <div style="background: var(--bg); padding: 40px 0 72px;">
        <div class="container">

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4 sms-reveal">
                <div class="news-search-wrap">
                    <svg class="news-search-icon" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                    <input type="text" id="newsSearchInput" class="news-search-input" placeholder="Cari berita...">
                </div>
                <div class="news-result-count" id="newsResultCount">
                    Menampilkan <strong>{{ $news->count() }}</strong> dari <strong>{{ $news->total() }}</strong> berita
                </div>
            </div>

            @if ($news->count())
                <div class="news-grid" id="newsGrid">
                    @foreach ($news as $item)
                        <div class="news-item" style="transition-delay:{{ ($loop->index % 3) * 70 }}ms"
                            data-title="{{ strtolower($item->title) }}"
                            data-category="{{ strtolower($item->category ?? '') }}">
                            <div class="news-card">
                                <div class="news-img">
                                    @if (!empty($item->image))
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                                            onerror="this.parentElement.innerHTML='<div class=\'news-img-icon\'><svg viewBox=\'0 0 24 24\'><path d=\'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z\'/><polyline points=\'14 2 14 8 20 8\'/></svg></div>'">
                                    @else
                                        <div class="news-img-icon">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                <polyline points="14 2 14 8 20 8" />
                                                <line x1="16" y1="13" x2="8" y2="13" />
                                                <line x1="16" y1="17" x2="8" y2="17" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="news-body">
                                    @if (!empty($item->category))
                                        <div class="news-cat">{{ $item->category }}</div>
                                    @endif
                                    <a href="{{ route('news.show', $item->slug) }}" class="news-title">
                                        {{ $item->title }}
                                    </a>
                                    @if (!empty($item->excerpt) || !empty($item->content))
                                        <p class="news-excerpt">
                                            {{ $item->excerpt ?? Str::limit(strip_tags($item->content), 120) }}
                                        </p>
                                    @endif
                                    <div class="news-meta">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                            <line x1="16" y1="2" x2="16" y2="6" />
                                            <line x1="8" y1="2" x2="8" y2="6" />
                                            <line x1="3" y1="10" x2="21" y2="10" />
                                        </svg>
                                        {{ $item->created_at->translatedFormat('d F Y') }}
                                        @if (!empty($item->views))
                                            <span class="news-meta-dot"></span>
                                            {{ number_format($item->views) }} tayangan
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="newsNoResult" style="display:none;">
                    <div class="news-empty">
                        <div class="news-empty-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                        </div>
                        <h3>Tidak ditemukan</h3>
                        <p>Coba kata kunci lain atau hapus pencarian.</p>
                    </div>
                </div>

                <div class="news-pagination" id="newsPaginationWrap">
                    @if ($news->onFirstPage())
                        <span class="news-page-btn disabled">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path d="M15 18l-6-6 6-6" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $news->previousPageUrl() }}" class="news-page-btn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path d="M15 18l-6-6 6-6" />
                            </svg>
                        </a>
                    @endif

                    @foreach ($news->getUrlRange(1, $news->lastPage()) as $page => $url)
                        @if ($page == $news->currentPage())
                            <span class="news-page-btn active">{{ $page }}</span>
                        @elseif(abs($page - $news->currentPage()) <= 2 || $page == 1 || $page == $news->lastPage())
                            <a href="{{ $url }}" class="news-page-btn">{{ $page }}</a>
                        @elseif(abs($page - $news->currentPage()) == 3)
                            <span class="news-page-btn disabled" style="border:none;background:transparent;">···</span>
                        @endif
                    @endforeach

                    @if ($news->hasMorePages())
                        <a href="{{ $news->nextPageUrl() }}" class="news-page-btn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </a>
                    @else
                        <span class="news-page-btn disabled">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </span>
                    @endif
                </div>
            @else
                <div class="news-empty sms-reveal">
                    <div class="news-empty-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                        </svg>
                    </div>
                    <h3>Belum ada berita</h3>
                    <p>Berita akan ditampilkan di sini setelah dipublikasikan.</p>
                </div>
            @endif

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        window.addEventListener('scroll', function() {
            document.querySelectorAll('.sms-reveal').forEach(function(el) {
                if (el.getBoundingClientRect().top < window.innerHeight - 60) el.classList.add('on');
            });
        });
        window.dispatchEvent(new Event('scroll'));

        var searchInput = document.getElementById('newsSearchInput');
        var items = document.querySelectorAll('.news-item');
        var noResult = document.getElementById('newsNoResult');
        var resultCount = document.getElementById('newsResultCount');
        var pagination = document.getElementById('newsPaginationWrap');
        var total = {{ $news->total() }};

        searchInput.addEventListener('input', function() {
            var q = this.value.trim().toLowerCase();
            var visible = 0;

            items.forEach(function(item) {
                var title = item.dataset.title || '';
                var category = item.dataset.category || '';
                var match = !q || title.includes(q) || category.includes(q);
                item.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            noResult.style.display = (visible === 0) ? '' : 'none';
            pagination.style.display = q ? 'none' : '';

            if (q) {
                resultCount.innerHTML = 'Menampilkan <strong>' + visible + '</strong> hasil untuk "<strong>' + q +
                    '</strong>"';
            } else {
                resultCount.innerHTML = 'Menampilkan <strong>{{ $news->count() }}</strong> dari <strong>' + total +
                    '</strong> berita';
            }
        });
    </script>
@endpush
