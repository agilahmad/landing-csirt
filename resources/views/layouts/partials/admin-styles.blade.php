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
    --red: #EF4444;
}

* { box-sizing: border-box; }

.adm-wrap {
    min-height: 100vh;
    background: var(--bg);
    padding-top: 88px;
    padding-bottom: 80px;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.adm-container {
    max-width: 1180px;
    margin: 0 auto;
    padding: 0 32px;
}

.adm-container-sm {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 32px;
}

.adm-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 32px;
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 500;
}

.adm-breadcrumb a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    transition: color .2s;
}

.adm-breadcrumb a:hover { color: var(--primary-hover); }

.adm-breadcrumb svg {
    width: 12px;
    height: 12px;
    stroke: var(--text-light);
    fill: none;
    stroke-width: 2.5;
    flex-shrink: 0;
}

.adm-section-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.adm-section-tag::before {
    content: '';
    width: 16px;
    height: 2px;
    background: var(--primary);
    border-radius: 2px;
}

.adm-page-title {
    font-size: clamp(24px, 3.5vw, 36px);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -.8px;
    color: var(--text-dark);
    margin-bottom: 6px;
}

.adm-page-desc {
    font-size: 14px;
    color: var(--text-muted);
    line-height: 1.6;
}

.adm-card {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
}

.adm-card-header {
    padding: 20px 28px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.adm-card-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.adm-card-header-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--primary-light);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.adm-card-header-icon svg {
    width: 18px;
    height: 18px;
    stroke: var(--primary);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.adm-card-title {
    font-size: 15px;
    font-weight: 800;
    color: var(--text-dark);
}

.adm-card-body { padding: 28px; }

.adm-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary);
    color: #fff;
    padding: 11px 22px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: background .2s, transform .2s, box-shadow .2s;
    font-family: 'Plus Jakarta Sans', sans-serif;
    white-space: nowrap;
    flex-shrink: 0;
}

.adm-btn-primary:hover {
    background: var(--primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(37,99,235,.32);
    color: #fff;
}

.adm-btn-primary:disabled { opacity: .6; cursor: not-allowed; transform: none; }

.adm-btn-primary svg {
    width: 15px;
    height: 15px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.adm-btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    color: var(--text-mid);
    padding: 11px 22px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    border: 1.5px solid var(--border);
    transition: all .25s;
    font-family: 'Plus Jakarta Sans', sans-serif;
    cursor: pointer;
}

.adm-btn-outline:hover {
    border-color: var(--primary);
    color: var(--primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.adm-btn-outline svg {
    width: 15px;
    height: 15px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.adm-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
}

.adm-alert-success { background: #ECFDF5; color: #065F46; border: 1.5px solid #A7F3D0; }

.adm-alert svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    flex-shrink: 0;
}

.adm-form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-bottom: 24px;
}

.adm-form-group:last-child { margin-bottom: 0; }

.adm-form-label {
    font-size: 13px;
    font-weight: 700;
    color: var(--text-dark);
}

.adm-form-label span { color: #EF4444; margin-left: 2px; }

.adm-form-control {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 14px;
    color: var(--text-dark);
    background: var(--bg);
    font-family: 'Plus Jakarta Sans', sans-serif;
    transition: border-color .2s, box-shadow .2s;
    outline: none;
}

.adm-form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    background: #fff;
}

.adm-form-control.is-invalid { border-color: #EF4444; }

.adm-form-error {
    font-size: 12px;
    color: #EF4444;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 5px;
}

.adm-form-error::before {
    content: '';
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: #EF4444;
    flex-shrink: 0;
}

.adm-form-hint {
    font-size: 12px;
    color: var(--text-muted);
    font-weight: 500;
}

.adm-reveal { opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s ease; }
.adm-reveal.on { opacity: 1; transform: translateY(0); }

@keyframes spin { to { transform: rotate(360deg); } }

@media (max-width: 768px) {
    .adm-wrap { padding-top: 80px; }
    .adm-container, .adm-container-sm { padding: 0 20px; }
}
</style>