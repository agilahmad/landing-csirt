@extends('layouts.public')

@section('title', 'Edit Pengguna — MK-CSIRT')

@push('css')
@include('layouts.partials.admin-styles')
<style>
.usr-avatar-lg {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), #0EA5E9);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 800;
    color: #fff;
    flex-shrink: 0;
    letter-spacing: -.5px;
}

.usr-identity {
    display: flex;
    align-items: center;
    gap: 14px;
}

.usr-identity-name {
    font-size: 15px;
    font-weight: 800;
    color: var(--text-dark);
    line-height: 1.3;
}

.usr-identity-email {
    font-size: 13px;
    color: var(--text-muted);
    margin-top: 2px;
}

.pw-section {
    background: var(--bg);
    border: 1.5px solid var(--border);
    border-radius: 14px;
    padding: 20px;
    margin-bottom: 24px;
}

.pw-section-label {
    font-size: 11px;
    font-weight: 700;
    color: var(--text-muted);
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.pw-section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}

.pw-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.pw-field-wrap {
    position: relative;
}

.pw-field-wrap .adm-form-control {
    padding-right: 44px;
}

.pw-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    display: flex;
    align-items: center;
    color: var(--text-light);
    transition: color .2s;
}

.pw-toggle:hover { color: var(--text-muted); }

.pw-toggle svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.cms-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 8px;
}

@media (max-width: 640px) {
    .pw-row { grid-template-columns: 1fr; }
    .cms-actions { flex-wrap: wrap; }
    .adm-btn-primary, .adm-btn-outline { flex: 1; justify-content: center; }
}
</style>
@endpush

@section('content')
<div class="adm-wrap">
    <div class="adm-container-sm">

        <div class="adm-breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            <a href="{{ route('admin.users.index') }}">Manajemen Pengguna</a>
            <svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            <span>Edit Pengguna</span>
        </div>

        <div style="margin-bottom: 40px;">
            <div class="adm-section-tag">Manajemen Pengguna</div>
            <h1 class="adm-page-title">Edit Pengguna</h1>
            <p class="adm-page-desc">Perbarui informasi akun pengguna.</p>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" id="editUserForm">
            @csrf
            @method('PUT')

            <div class="adm-card">
                <div class="adm-card-header">
                    <div class="usr-identity">
                        <div class="usr-avatar-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <div>
                            <div class="usr-identity-name">{{ $user->name }}</div>
                            <div class="usr-identity-email">{{ $user->email }}</div>
                        </div>
                    </div>
                </div>
                <div class="adm-card-body">

                    <div class="adm-form-group">
                        <label class="adm-form-label" for="name">Nama Lengkap <span>*</span></label>
                        <input type="text" id="name" name="name" class="adm-form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" autocomplete="off">
                        @error('name')<span class="adm-form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="adm-form-group">
                        <label class="adm-form-label" for="email">Alamat Email <span>*</span></label>
                        <input type="email" id="email" name="email" class="adm-form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" autocomplete="off">
                        @error('email')<span class="adm-form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="adm-form-group" style="margin-bottom: 0;">
                        <label class="adm-form-label" for="role">Role <span>*</span></label>
                        <select id="role" name="role" class="adm-form-control @error('role') is-invalid @enderror">
                            @foreach ($roles as $role)
                            <option value="{{ $role->value }}" {{ (old('role', $user->role->value) === $role->value) ? 'selected' : '' }}>{{ $role->value }}</option>
                            @endforeach
                        </select>
                        @error('role')<span class="adm-form-error">{{ $message }}</span>@enderror
                    </div>

                </div>
            </div>

            <div class="adm-card">
                <div class="adm-card-header">
                    <div class="adm-card-header-left">
                        <div class="adm-card-header-icon">
                            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <span class="adm-card-title">Ubah Password</span>
                    </div>
                </div>
                <div class="adm-card-body">
                        <div class="pw-section">
                            <div class="pw-section-label">Opsional — kosongkan jika tidak ingin mengubah</div>

                            <div class="adm-form-group mb-4">
                                <label class="adm-form-label" for="password">Password Sebelumnya</label>
                                <div class="pw-field-wrap">
                                    <input type="password" id="current_password" name="current_password"
                                        class="adm-form-control @error('current_password') is-invalid @enderror"
                                        placeholder="Konfirmasi Password Saat Ini">
                                    <button type="button" class="pw-toggle" onclick="togglePw('current_password', 'eyeA')">
                                        <svg id="eyeA" viewBox="0 0 24 24">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="adm-form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="pw-row">
                                <div class="adm-form-group" style="margin-bottom: 0;">
                                    <label class="adm-form-label" for="password">Password Baru</label>
                                    <div class="pw-field-wrap">
                                        <input type="password" id="password" name="password"
                                            class="adm-form-control @error('password') is-invalid @enderror"
                                            placeholder="Minimal 8 karakter">
                                        <button type="button" class="pw-toggle" onclick="togglePw('password', 'eyeA')">
                                            <svg id="eyeA" viewBox="0 0 24 24">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <span class="adm-form-error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="adm-form-group" style="margin-bottom: 0;">
                                    <label class="adm-form-label" for="password_confirmation">Konfirmasi Password</label>
                                    <div class="pw-field-wrap">
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            class="adm-form-control" placeholder="Ulangi password baru">
                                        <button type="button" class="pw-toggle"
                                            onclick="togglePw('password_confirmation', 'eyeB')">
                                            <svg id="eyeB" viewBox="0 0 24 24">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>

            <div class="cms-actions">
                <button type="submit" class="adm-btn-primary" id="submitBtn">
                    <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.users.index') }}" class="adm-btn-outline">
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
var eyeOpen = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
var eyeClose = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';

function togglePw(fieldId, iconId) {
    var field = document.getElementById(fieldId);
    var icon = document.getElementById(iconId);
    var hidden = field.type === 'password';
    field.type = hidden ? 'text' : 'password';
    icon.innerHTML = hidden ? eyeClose : eyeOpen;
}

document.getElementById('editUserForm').addEventListener('submit', function() {
    var btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Menyimpan...';
});
</script>
@endpush
