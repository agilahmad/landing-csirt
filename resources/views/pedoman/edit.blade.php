@extends('layouts.public')

@section('title', 'Edit Pedoman Teknis — MK-CSIRT')

@push('css')
@include('layouts.partials.admin-styles')
<style>
.pt-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 24px;
}

.cms-upload-zone {
    border: 2px dashed var(--border);
    border-radius: 12px;
    padding: 28px 20px;
    text-align: center;
    cursor: pointer;
    transition: all .25s;
    background: var(--bg);
    position: relative;
}

.cms-upload-zone:hover,
.cms-upload-zone.drag-over {
    border-color: var(--primary);
    background: var(--primary-light);
}

.cms-upload-zone input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
    width: 100%;
    height: 100%;
}

.cms-upload-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #fff;
    border: 1.5px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    box-shadow: var(--shadow);
}

.cms-upload-icon svg {
    width: 22px;
    height: 22px;
    stroke: var(--primary);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.cms-upload-label {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 4px;
}

.cms-upload-sub {
    font-size: 12px;
    color: var(--text-muted);
}

.cms-current-file {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    background: var(--bg);
    border: 1.5px solid var(--border);
    border-radius: 12px;
    margin-bottom: 12px;
    text-decoration: none;
    transition: border-color .2s, background .2s;
}

.cms-current-file:hover {
    border-color: var(--primary);
    background: var(--primary-light);
}

.cms-current-file-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.cms-current-file-icon svg {
    width: 18px;
    height: 18px;
    stroke: var(--primary);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.cms-current-file-info { flex: 1; min-width: 0; }

.cms-current-file-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 2px;
}

.cms-current-file-sub {
    font-size: 11px;
    color: var(--text-muted);
}

.cms-current-file-arr {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1.5px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all .2s;
}

.cms-current-file-arr svg {
    width: 12px;
    height: 12px;
    stroke: var(--text-light);
    fill: none;
    stroke-width: 2.5;
}

.cms-current-file:hover .cms-current-file-arr {
    background: var(--primary);
    border-color: var(--primary);
}

.cms-current-file:hover .cms-current-file-arr svg { stroke: #fff; }

.cms-file-selected {
    display: none;
    align-items: center;
    gap: 12px;
    margin-top: 14px;
    padding: 12px 14px;
    background: #ECFDF5;
    border: 1.5px solid #A7F3D0;
    border-radius: 10px;
}

.cms-file-selected svg {
    width: 18px;
    height: 18px;
    stroke: #059669;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
}

.cms-file-selected-name {
    font-size: 13px;
    font-weight: 700;
    color: #065F46;
    flex: 1;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.cms-file-clear {
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    display: flex;
    align-items: center;
    color: #059669;
    transition: color .2s;
    flex-shrink: 0;
}

.cms-file-clear:hover { color: #EF4444; }

.cms-file-clear svg {
    width: 15px;
    height: 15px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
}

.cms-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 8px;
}

@media (max-width: 640px) {
    .pt-form-row { grid-template-columns: 1fr; }
    .cms-actions { flex-wrap: wrap; }
    .adm-btn-primary, .adm-btn-outline { flex: 1; justify-content: center; }
}
</style>
@endpush

@section('content')
<div class="adm-wrap">
    <div class="adm-container-sm">

        <div class="adm-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            <a href="{{ route('admin.pedoman-teknis.index') }}">Pedoman Teknis</a>
            <svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            <span>Edit Pedoman</span>
        </div>

        <div style="margin-bottom: 40px;">
            <div class="adm-section-tag">Pedoman Teknis</div>
            <h1 class="adm-page-title">Edit Pedoman Teknis</h1>
            <p class="adm-page-desc">Perbarui informasi dokumen panduan teknis.</p>
        </div>

        <form method="POST" action="{{ route('admin.pedoman-teknis.update', $pedoman) }}" enctype="multipart/form-data" id="pedomanForm">
            @csrf
            @method('PUT')

            <div class="adm-card">
                <div class="adm-card-header">
                    <div class="adm-card-header-left">
                        <div class="adm-card-header-icon">
                            <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </div>
                        <span class="adm-card-title">Informasi Dokumen</span>
                    </div>
                </div>
                <div class="adm-card-body">

                    <div class="adm-form-group">
                        <label class="adm-form-label" for="title">Judul Dokumen <span>*</span></label>
                        <input type="text" id="title" name="title" class="adm-form-control @error('title') is-invalid @enderror" placeholder="cth. Panduan Penanganan Insiden Web Defacement" value="{{ old('title', $pedoman->title) }}" autocomplete="off">
                        @error('title')<span class="adm-form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="pt-form-row">
                        <div class="adm-form-group" style="margin-bottom: 0;">
                            <label class="adm-form-label" for="category">Kategori <span>*</span></label>
                            <input type="text" id="category" name="category" class="adm-form-control @error('category') is-invalid @enderror" placeholder="cth. Insiden, Serangan, Ancaman" value="{{ old('category', $pedoman->category) }}" autocomplete="off">
                            @error('category')<span class="adm-form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-form-group" style="margin-bottom: 0;">
                            <label class="adm-form-label" for="platform">Platform <span>*</span></label>
                            <input type="text" id="platform" name="platform" class="adm-form-control @error('platform') is-invalid @enderror" placeholder="cth. Web, Database, Email, Jaringan" value="{{ old('platform', $pedoman->platform) }}" autocomplete="off">
                            @error('platform')<span class="adm-form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="adm-form-group" style="margin-bottom: 0;">
                        <label class="adm-form-label" for="icon">SVG Icon <span style="font-weight:500;color:var(--text-muted);">(opsional)</span></label>
                        <textarea id="icon" name="icon" rows="3" class="adm-form-control @error('icon') is-invalid @enderror" placeholder="Paste konten SVG path di sini...">{{ old('icon', $pedoman->icon) }}</textarea>
                        <span class="adm-form-hint">Isi dengan path SVG (konten di dalam tag &lt;svg&gt;). Biarkan kosong untuk icon default.</span>
                        @error('icon')<span class="adm-form-error">{{ $message }}</span>@enderror
                    </div>

                </div>
            </div>

            <div class="adm-card">
                <div class="adm-card-header">
                    <div class="adm-card-header-left">
                        <div class="adm-card-header-icon">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        </div>
                        <span class="adm-card-title">File Dokumen</span>
                    </div>
                </div>
                <div class="adm-card-body">
                    <div class="adm-form-group" style="margin-bottom: 0;">

                        @if ($pedoman->file_path)
                        <a href="{{ Storage::url($pedoman->file_path) }}" target="_blank" class="cms-current-file">
                            <div class="cms-current-file-icon">
                                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </div>
                            <div class="cms-current-file-info">
                                <div class="cms-current-file-label">File saat ini</div>
                                <div class="cms-current-file-sub">Klik untuk membuka. Upload file baru di bawah untuk mengganti.</div>
                            </div>
                            <div class="cms-current-file-arr">
                                <svg viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            </div>
                        </a>
                        @endif

                        <div class="cms-upload-zone" id="uploadZone">
                            <input type="file" id="file" name="file" accept=".pdf,.doc,.docx" onchange="handleFileUpload(this)">
                            <div class="cms-upload-icon">
                                <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </div>
                            <div class="cms-upload-label">{{ $pedoman->file_path ? 'Klik atau seret untuk mengganti file' : 'Klik atau seret file ke sini' }}</div>
                            <div class="cms-upload-sub">Format PDF, DOC, DOCX — Maksimal 20MB. Kosongkan jika tidak ingin mengganti.</div>
                        </div>
                        @error('file')<span class="adm-form-error">{{ $message }}</span>@enderror

                        <div class="cms-file-selected" id="fileSelected">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            <span class="cms-file-selected-name" id="fileName">—</span>
                            <button type="button" class="cms-file-clear" onclick="clearFile()">
                                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <div class="cms-actions">
                <button type="submit" class="adm-btn-primary" id="submitBtn">
                    <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.pedoman-teknis.index') }}" class="adm-btn-outline">
                    <svg viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('js')
<script>
function handleFileUpload(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        if (file.size > 20 * 1024 * 1024) {
            alert('Ukuran file melebihi 20MB. Silakan pilih file yang lebih kecil.');
            input.value = '';
            return;
        }
        document.getElementById('fileName').textContent = file.name;
        document.getElementById('fileSelected').style.display = 'flex';
        document.getElementById('uploadZone').style.borderColor = 'var(--primary)';
        document.getElementById('uploadZone').style.background = 'var(--primary-light)';
    }
}

function clearFile() {
    document.getElementById('file').value = '';
    document.getElementById('fileSelected').style.display = 'none';
    document.getElementById('uploadZone').style.borderColor = '';
    document.getElementById('uploadZone').style.background = '';
}

var uploadZone = document.getElementById('uploadZone');
uploadZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('drag-over');
});
uploadZone.addEventListener('dragleave', function() {
    this.classList.remove('drag-over');
});
uploadZone.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('drag-over');
    var files = e.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('file').files = files;
        handleFileUpload(document.getElementById('file'));
    }
});

document.getElementById('pedomanForm').addEventListener('submit', function() {
    var btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Menyimpan...';
});

window.addEventListener('scroll', function() {
    document.querySelectorAll('.adm-reveal').forEach(function(el) {
        if (el.getBoundingClientRect().top < window.innerHeight - 60) el.classList.add('on');
    });
});
window.dispatchEvent(new Event('scroll'));
</script>
@endpush