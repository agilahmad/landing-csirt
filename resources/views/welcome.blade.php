@extends('layouts.public')

@section('title', 'CSIRT MKRI')

@push('css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')

    <section id="beranda">
        <div class="sms-hero-slider {{ $news->isEmpty() ? 'static-mode' : '' }}" id="smsSlider">

            @forelse ($news->take(3) as $index => $item)
                @php
                    $words = explode(' ', strip_tags($item->title));
                    $half = (int) ceil(count($words) / 2);
                    $line1 = implode(' ', array_slice($words, 0, $half));
                    $line2 = implode(' ', array_slice($words, $half));
                @endphp

                <div class="sms-slide {{ $index === 0 ? 'active' : '' }}">
                    <div class="sms-slide-bg"
                        @if ($item->image) style="background-image: url('{{ Storage::url($item->image) }}');" @endif>
                    </div>

                    <div class="sms-slide-overlay"></div>

                    <div class="sms-slide-content">
                        <h1 class="sms-slide-title">
                            {{ $line1 }}<br>
                            <span>{{ $line2 }}</span>
                        </h1>
                    </div>
                </div>

            @empty

                <div class="sms-slide active sms-slide-1">
                    <div class="sms-slide-bg"></div>
                    <div class="sms-slide-overlay"></div>

                    <div class="sms-slide-content">
                        <h1 class="sms-slide-title">
                            Selamat Datang<br>
                            <span>di Portal Resmi MK CSIRT</span>
                        </h1>
                    </div>
                </div>
            @endforelse

            @if ($news->isNotEmpty())

                <div class="sms-slider-controls">
                    @foreach ($news->take(3) as $i => $item)
                        <button class="sms-slider-dot {{ $i === 0 ? 'active' : '' }}"
                            onclick="smsGoTo({{ $i }})">
                        </button>
                    @endforeach
                </div>

                <div class="sms-slider-arrows">

                    <button class="sms-slider-arr" onclick="smsPrev()" aria-label="Previous">

                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">

                            <path d="M15 18l-6-6 6-6" />

                        </svg>

                    </button>

                    <button class="sms-slider-arr" onclick="smsNext()" aria-label="Next">

                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">

                            <path d="M9 18l6-6-6-6" />

                        </svg>

                    </button>

                </div>

            @endif

        </div>
    </section>

    <section id="tentang" class="sms-section">
        <div class="container">
            <div class="sms-reveal mb-2">
                <div style="max-width:640px;">
                    <div class="sms-section-tag">Tentang Kami</div>
                    <h2 class="sms-section-title">MK-CSIRT Mahkamah Konstitusi</h2>
                    <p class="sms-section-desc">Computer Security Insident Response Team (CSIRT), disingkat MK-CSIRT
                        merupakan CSIRT sektor Pemerintahan Pusat yang ditetapkan oleh Sekretaris Jenderal Mahkamah
                        Konstitusi Republik Indonesia (MKRI) dalam Keputusan Nomor 4.1 Tahun 2025 tentang Penetapan Computer
                        Security Insident Response Team Mahkamah Konstitusi.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="rcf" class="sms-section-w">
        <div class="container">
            <div class="sms-rcf-layout sms-reveal">
                <div class="sms-rcf-img-wrap">
                    <img src="{{ asset('assets/images/features-4.svg') }}" alt="RCF Illustration"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="sms-rcf-img-fallback" style="display:none;position:absolute;inset:0;">
                        <svg viewBox="0 0 64 64"
                            style="width:80px;height:80px;opacity:.25;stroke:var(--primary);fill:none;stroke-width:1.5">
                            <path d="M32 6L6 16v16c0 14 11 26 26 28 15-2 26-14 26-28V16L32 6z" />
                            <polyline points="22 32 28 38 42 24" />
                        </svg>
                    </div>
                    <div class="sms-rcf-img-badge">
                        <div class="sms-rcf-img-badge-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            </svg>
                        </div>
                        <div class="sms-rcf-img-badge-text">
                            <strong>RFC-2350</strong>
                            <span>RFC</span>
                        </div>
                    </div>
                </div>
                <div class="sms-rcf-content">
                    <div class="sms-section-tag">RFC</div>
                    <h2 class="sms-section-title">RFC-2350</h2>
                    <p class="sms-section-desc" style="max-width:520px">Informasi dasar mengenai MK-CSIRT dalam bahasa
                        Indonesia, menjelaskan tanggung jawab, layanan, dan cara menghubungi MK-CSIRT.</p>
                    <div style="margin-top:32px;">
                        <a href="{{ asset('uploads/documents/RFC-2350 TTIS MK CSIRT 2025.pdf') }}" target="_blank"
                            class="sms-btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            Unduh Dokumen RFC
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="pedoman" class="sms-section">
        <div class="container">
            <div class="sms-reveal mb-5">
                <div class="sms-section-tag">Pedoman Teknis</div>
                <h2 class="sms-section-title">Panduan Pedoman Teknis</h2>
                <p class="sms-section-desc" style="max-width:520px">Dokumen panduan teknis penanganan insiden keamanan siber
                    sebagai acuan dalam proses identifikasi, mitigasi, dan pemulihan insiden.</p>
            </div>
            <div class="sms-ped-grid sms-reveal">
                @foreach ($pedoman ?? [] as $item)
                    <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="sms-ped-link-card">
                        <div class="sms-ped-link-top">
                            <div class="sms-ped-link-icon">
                                <svg viewBox="0 0 24 24">{!! $item->icon !!}</svg>
                            </div>
                            <div class="sms-ped-link-arr"><svg viewBox="0 0 24 24">
                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                </svg></div>
                        </div>
                        <div>
                            <div class="sms-ped-link-tag">{{ $item->category }} · {{ $item->platform }}</div>
                            <h3 class="sms-ped-link-title">{{ $item->title }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

   <section id="berita" class="sms-section-w">
    <div class="container">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:48px;"
            class="sms-reveal">
            <div>
                <div class="sms-section-tag">Berita</div>
                <h2 class="sms-section-title" style="margin-bottom:0;">Update Terkini</h2>
            </div>
            @if ($news->count() > 0)
                <a href="{{ route('news.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:14px;font-weight:600;color:var(--primary);text-decoration:none;">
                    Lihat Semua
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            @endif
        </div>
        @if ($news->count() > 0)
            <div class="sms-news-grid sms-reveal">
                @foreach ($news as $item)
                    <a href="{{ route('news.show', $item->slug) }}" class="sms-news-card">
                        @if ($item->image)
                            <img class="sms-news-thumb" src="{{ Storage::url($item->image) }}"
                                alt="{{ $item->title }}">
                        @else
                            <div class="sms-news-thumb-placeholder">
                                <div class="sms-news-img-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                        <line x1="16" y1="13" x2="8" y2="13" />
                                        <line x1="16" y1="17" x2="8" y2="17" />
                                    </svg>
                                </div>
                            </div>
                        @endif
                        <div class="sms-news-body">
                            <div class="sms-news-title">{{ $item->title }}</div>
                            <p class="sms-news-excerpt">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div style="text-align:center;padding:48px 0;color:var(--text-muted);">
                <p style="font-size:15px;font-weight:600;">Belum ada berita tersedia.</p>
            </div>
        @endif
    </div>
</section>

    <section id="laporan" class="sms-section">
        <div class="container">
            <div class="sms-report-wrap sms-reveal">
                <div class="sms-report-info">
                    <div class="sms-section-tag">Laporan Komunitas</div>
                    <h2 class="sms-section-title">Laporkan Insiden Keamanan</h2>
                    <p class="sms-section-desc">Temukan kerentanan atau insiden pada sistem kami? Bantu kami menjaga
                        keamanan digital Mahkamah Konstitusi dengan melaporkannya.</p>
                    <div class="sms-report-info-list">
                        <div class="sms-report-info-item">
                            <div class="sms-report-info-item-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                </svg>
                            </div>
                            <div class="sms-report-info-item-text">
                                <strong>Responsible Disclosure</strong>
                                <span>Laporan Anda akan ditangani secara profesional dan konfidensial sesuai kebijakan
                                    MK-CSIRT.</span>
                            </div>
                        </div>
                        <div class="sms-report-info-item">
                            <div class="sms-report-info-item-icon">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                            <div class="sms-report-info-item-text">
                                <strong>Respon Cepat</strong>
                                <span>Tim kami akan menindaklanjuti laporan Anda pada waktu
                                    kerja.</span>
                            </div>
                        </div>
                        <div class="sms-report-info-item">
                            <div class="sms-report-info-item-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                            </div>
                            <div class="sms-report-info-item-text">
                                <strong>Komunitas Aman</strong>
                                <span>Bersama-sama kita jaga ekosistem digital peradilan konstitusi yang aman dan
                                    terpercaya.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sms-report-form-card">
                    <div style="margin-bottom:28px;">
                        <h3 style="font-size:18px;font-weight:800;color:var(--text-dark);margin:0 0 6px;">Form Laporan
                            Insiden</h3>
                        <p style="font-size:13px;color:var(--text-muted);margin:0;">Isi formulir berikut dengan informasi
                            yang akurat dan lengkap.</p>
                    </div>

                    <form action="{{ route('community-report.submit') }}" method="POST" id="reportForm" enctype="multipart/form-data">
                        @csrf

                        <div class="sms-form-group">
                            <label class="sms-form-label" for="reporter_name">Nama Pelapor <span>*</span></label>
                            <input type="text" id="reporter_name" name="reporter_name"
                                class="sms-form-control @error('reporter_name') is-invalid @enderror"
                                placeholder="Masukkan nama lengkap Anda" value="{{ old('reporter_name') }}">
                            @error('reporter_name')
                                <span class="sms-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sms-form-group">
                            <label class="sms-form-label" for="reporter_email">Email Pelapor <span>*</span></label>
                            <input type="email" id="reporter_email" name="reporter_email"
                                class="sms-form-control @error('reporter_email') is-invalid @enderror"
                                placeholder="Masukkan Email Anda" value="{{ old('reporter_email') }}">
                            @error('reporter_email')
                                <span class="sms-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sms-form-group">
                            <label class="sms-form-label" for="application_name">Aplikasi / Sistem Terdampak
                                <span>*</span></label>
                            <input type="text" id="application_name" name="application_name"
                                class="sms-form-control @error('application_name') is-invalid @enderror"
                                placeholder="Masukkan nama aplikasi" value="{{ old('application_name') }}">
                            @error('application_name')
                                <span class="sms-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sms-form-group mb-2">
                            <label class="sms-form-label">Upload Bukti <span>*</span></label>

                            <span class="upload-hint">
                                Format: PDF, JPG, JPEG, PNG • Maksimal 5MB
                            </span>

                            <div class="upload-wrapper">
                                <button type="button" class="upload-btn"
                                    onclick="document.getElementById('file_path').click()">

                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="17 8 12 3 7 8" />
                                        <line x1="12" y1="3" x2="12" y2="15" />
                                    </svg>

                                    Pilih File
                                </button>

                                <span id="file_path_label" class="upload-filename">
                                    Belum ada file dipilih
                                </span>
                            </div>

                            <input type="file" id="file_path" name="file_path" accept=".pdf,.png,.jpg,.jpeg"
                                class="upload-input @error('file_path') is-invalid @enderror"
                                onchange="document.getElementById('file_path_label').textContent=this.files.length ? this.files[0].name : 'Belum ada file dipilih'">

                            @error('file_path')
                                <span class="sms-form-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="sms-form-group" style="margin-bottom:0;">
                            <label class="sms-form-label" for="vulnerability_name">Nama Kerentanan
                                <span>*</span></label>
                            <input type="text" id="vulnerability_name" name="vulnerability_name"
                                class="sms-form-control @error('vulnerability_name') is-invalid @enderror"
                                placeholder="cth. XSS, SQLi, IDOR..." value="{{ old('vulnerability_name') }}">
                            @error('vulnerability_name')
                                <span class="sms-form-error">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="sms-form-group" style="margin-top:20px;">
                            <label class="sms-form-label">Tingkat Keparahan <span>*</span></label>
                            @error('severity')
                                <span class="sms-form-error">{{ $message }}</span>
                            @enderror
                            <div class="sms-severity-grid" style="margin-top:8px;">
                                @foreach (\App\Enums\Severity::cases() as $sev)
                                    <div class="sms-severity-opt">
                                        <input type="radio" id="severity_{{ $sev->value }}" name="severity"
                                            value="{{ $sev->value }}"
                                            {{ old('severity') === $sev->value ? 'checked' : '' }}>
                                        <label class="sms-severity-label" for="severity_{{ $sev->value }}">
                                            <span
                                                class="sms-severity-dot sms-severity-dot-{{ strtolower($sev->value) }}"></span>
                                            {{ $sev->value }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div style="margin-top:28px;">
                            <button type="submit" class="sms-btn-primary" style="width:100%;justify-content:center;"
                                id="reportSubmitBtn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <line x1="22" y1="2" x2="11" y2="13" />
                                    <polygon points="22 2 15 22 11 13 2 9 22 2" />
                                </svg>
                                Kirim Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section id="hubungi" class="sms-section-w">
        <div class="container">
            <div class="sms-reveal mb-5">
                <div class="sms-section-tag">Hubungi Kami</div>
                <h2 class="sms-section-title">Ada Pertanyaan?</h2>
                <p class="sms-section-desc" style="max-width:480px">Tim kami siap membantu Anda.</p>
            </div>
            <div class="sms-con-grid sms-reveal">
                <div class="sms-con-card">
                    <div class="sms-con-card-icon"><svg viewBox="0 0 24 24">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg></div>
                    <div>
                        <div class="sms-con-card-label">Alamat</div>
                        <p class="sms-con-card-value">Gd. Mahkamah Konstitusi 3 Lantai 8 Jl. Medan Merdeka Barat No.5-6</p>
                        <p class="sms-con-card-sub">Jakarta Pusat, Indonesia, 10110.</p>
                    </div>
                </div>
                <div class="sms-con-card">
                    <div class="sms-con-card-icon"><svg viewBox="0 0 24 24">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.32 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6 6l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.72 16z" />
                        </svg></div>
                    <div>
                        <div class="sms-con-card-label">Telepon</div>
                        <p class="sms-con-card-value">+6221 23529000</p>
                    </div>
                </div>
                <div class="sms-con-card">
                    <div class="sms-con-card-icon"><svg viewBox="0 0 24 24">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg></div>
                    <div>
                        <div class="sms-con-card-label">Email</div>
                        <p class="sms-con-card-value">csirt@mkri.id</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('js')
    <script>
        var smsIdx = 0,
            smsTotal = 3,
            smsTimer;

        function smsGoTo(n) {
            var slides = document.querySelectorAll('.sms-slide');
            var dots = document.querySelectorAll('.sms-slider-dot');
            slides[smsIdx].classList.remove('active');
            dots[smsIdx].classList.remove('active');
            smsIdx = (n + smsTotal) % smsTotal;
            slides[smsIdx].classList.add('active');
            dots[smsIdx].classList.add('active');
        }

        function smsNext() {
            smsGoTo(smsIdx + 1);
            smsResetTimer();
        }

        function smsPrev() {
            smsGoTo(smsIdx - 1);
            smsResetTimer();
        }

        function smsResetTimer() {
            clearInterval(smsTimer);
            smsTimer = setInterval(smsNext, 6000);
        }
        smsResetTimer();

        window.addEventListener('scroll', function() {
            document.querySelectorAll('.sms-reveal').forEach(function(el) {
                if (el.getBoundingClientRect().top < window.innerHeight - 60) el.classList.add('on');
            });
        });
        window.dispatchEvent(new Event('scroll'));

        document.getElementById('reportForm').addEventListener('submit', function() {
            var btn = document.getElementById('reportSubmitBtn');
            btn.disabled = true;
            btn.innerHTML =
                '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Mengirim...';
        });

        document.getElementById('reportForm').addEventListener('submit', function() {
            var btn = document.getElementById('reportSubmitBtn');
            btn.disabled = true;
            btn.innerHTML =
                '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Mengirim...';
        });

        @if (session('report_success'))
            Swal.fire({
                icon: 'success',
                title: 'Laporan Terkirim!',
                text: 'Terima kasih. Tim MK-CSIRT akan segera menindaklanjuti laporan Anda.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2563EB',
            });
        @endif

        @php $formError = $errors->first('form'); @endphp
        @if ($formError)
            Swal.fire({
                icon: 'error',
                title: 'Gagal Mengirim',
                text: '{{ $formError }}',
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#2563EB',
            });
        @endif

        @if ($errors->any() && !$errors->has('form'))
            Swal.fire({
                icon: 'warning',
                title: 'Periksa Kembali',
                text: 'Terdapat kesalahan pada formulir. Silakan periksa kembali isian Anda.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2563EB',
            });
        @endif
    </script>
    <style>
        @keyframes spin {
            to {
                transform: rotate(360deg)
            }
        }
    </style>
@endpush
