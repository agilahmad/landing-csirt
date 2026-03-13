@extends('layouts.public')

@section('title', 'Tambah Berita — MK-CSIRT')
@push('css')
@include('layouts.partials.admin-styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.snow.min.css" rel="stylesheet">
<style>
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

.cms-img-preview-wrap {
    margin-top: 14px;
    display: none;
}

.cms-img-preview-inner {
    position: relative;
    display: inline-block;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
}

.cms-img-preview {
    max-width: 260px;
    max-height: 160px;
    border-radius: 12px;
    object-fit: cover;
    display: block;
}

.cms-img-remove {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(0,0,0,.5);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .2s;
}

.cms-img-remove:hover { background: #EF4444; }

.cms-img-remove svg {
    width: 14px;
    height: 14px;
    stroke: #fff;
    fill: none;
    stroke-width: 2.5;
}

.cms-editor-wrap {
    border: 1.5px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    transition: border-color .2s, box-shadow .2s;
    background: #fff;
}

.cms-editor-wrap:focus-within {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

.cms-editor-wrap.is-invalid { border-color: #EF4444; }

.ql-toolbar.ql-snow {
    border: none !important;
    border-bottom: 1.5px solid var(--border) !important;
    background: var(--bg);
    padding: 10px 12px;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.ql-container.ql-snow {
    border: none !important;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14px;
}

.ql-editor {
    min-height: 280px;
    padding: 16px 18px;
    color: var(--text-dark);
    line-height: 1.75;
}

.ql-editor.ql-blank::before {
    color: var(--text-light);
    font-style: normal;
    font-size: 14px;
}

.ql-snow .ql-stroke { stroke: var(--text-muted); }
.ql-snow .ql-fill { fill: var(--text-muted); }
.ql-snow.ql-toolbar button:hover .ql-stroke,
.ql-snow.ql-toolbar button.ql-active .ql-stroke { stroke: var(--primary); }
.ql-snow.ql-toolbar button:hover .ql-fill,
.ql-snow.ql-toolbar button.ql-active .ql-fill { fill: var(--primary); }
.ql-snow.ql-toolbar button:hover,
.ql-snow.ql-toolbar button.ql-active { background: var(--primary-light); border-radius: 6px; }

.cms-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 8px;
}

.cms-word-count {
    margin-left: auto;
    font-size: 12px;
    color: var(--text-light);
    font-weight: 500;
}

@media (max-width: 768px) {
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
            <a href="{{ route('admin.news.index') }}">Manajemen Berita</a>
            <svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            <span>Tambah Berita</span>
        </div>

        <div style="margin-bottom: 40px;">
            <div class="adm-section-tag">Manajemen Berita</div>
            <h1 class="adm-page-title">Tambah Berita Baru</h1>
            <p class="adm-page-desc">Buat artikel berita baru untuk ditampilkan di halaman utama MK-CSIRT.</p>
        </div>

        <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" id="newsForm">
            @csrf

            <div class="adm-card">
                <div class="adm-card-header">
                    <div class="adm-card-header-left">
                        <div class="adm-card-header-icon">
                            <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </div>
                        <span class="adm-card-title">Informasi Artikel</span>
                    </div>
                </div>
                <div class="adm-card-body">
                    <div class="adm-form-group">
                        <label class="adm-form-label" for="title">Judul Berita <span>*</span></label>
                        <input type="text" id="title" name="title" class="adm-form-control @error('title') is-invalid @enderror" placeholder="Masukkan judul berita yang menarik..." value="{{ old('title') }}" autocomplete="off">
                        @error('title')<span class="adm-form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="adm-form-group" style="margin-bottom: 0;">
                        <label class="adm-form-label">Konten Berita <span>*</span></label>
                        <div class="cms-editor-wrap @error('content') is-invalid @enderror">
                            <div id="quillEditor"></div>
                        </div>
                        <input type="hidden" name="content" id="contentInput" value="{{ old('content') }}">
                        @error('content')<span class="adm-form-error">{{ $message }}</span>@enderror
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 6px;">
                            <span class="adm-form-hint">Gunakan toolbar untuk memformat teks.</span>
                            <span class="cms-word-count" id="wordCount">0 kata</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="adm-card">
                <div class="adm-card-header">
                    <div class="adm-card-header-left">
                        <div class="adm-card-header-icon">
                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </div>
                        <span class="adm-card-title">Gambar Thumbnail</span>
                    </div>
                </div>
                <div class="adm-card-body">
                    <div class="adm-form-group" style="margin-bottom: 0;">
                        <div class="cms-upload-zone" id="uploadZone">
                            <input type="file" id="image" name="image" accept="image/*" onchange="handleImageUpload(this)">
                            <div class="cms-upload-icon">
                                <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </div>
                            <div class="cms-upload-label">Klik atau seret gambar ke sini</div>
                            <div class="cms-upload-sub">Format JPG, PNG, GIF — Maksimal 2MB</div>
                        </div>
                        @error('image')<span class="adm-form-error">{{ $message }}</span>@enderror
                        <div class="cms-img-preview-wrap" id="imgPreviewWrap">
                            <div class="cms-img-preview-inner">
                                <img id="imgPreview" class="cms-img-preview" src="" alt="Preview">
                                <button type="button" class="cms-img-remove" onclick="removeImage()">
                                    <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cms-actions">
                <button type="submit" class="adm-btn-primary" id="submitBtn">
                    <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Publikasikan Berita
                </button>
                <a href="{{ route('admin.news.index') }}" class="adm-btn-outline">
                    <svg viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    Batal
                </a>
            </div>
        </form>

    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.min.js"></script>
<script>
var quill = new Quill('#quillEditor', {
    theme: 'snow',
    placeholder: 'Tulis konten berita di sini...',
    modules: {
        toolbar: [
            [{ 'header': [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'indent': '-1'}, { 'indent': '+1' }],
            [{ 'align': [] }],
            ['blockquote', 'code-block'],
            ['link'],
            ['clean']
        ]
    }
});

var oldContent = document.getElementById('contentInput').value;
if (oldContent) quill.root.innerHTML = oldContent;

quill.on('text-change', function() {
    var html = quill.root.innerHTML;
    document.getElementById('contentInput').value = html === '<p><br></p>' ? '' : html;
    var text = quill.getText().trim();
    var words = text ? text.split(/\s+/).filter(Boolean).length : 0;
    document.getElementById('wordCount').textContent = words + ' kata';
});

function handleImageUpload(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file melebihi 2MB. Silakan pilih gambar yang lebih kecil.');
            input.value = '';
            return;
        }
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imgPreview').src = e.target.result;
            document.getElementById('imgPreviewWrap').style.display = 'block';
            document.getElementById('uploadZone').style.borderColor = 'var(--primary)';
            document.getElementById('uploadZone').style.background = 'var(--primary-light)';
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('imgPreviewWrap').style.display = 'none';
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
        document.getElementById('image').files = files;
        handleImageUpload(document.getElementById('image'));
    }
});

document.getElementById('newsForm').addEventListener('submit', function() {
    var btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Menyimpan...';
});
</script>
@endpush