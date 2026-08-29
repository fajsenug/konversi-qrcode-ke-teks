<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Konversi QR Code ke Teks &amp; Universal Scanner — DAWN WEBDEV</title>
  <meta name="description" content="Aplikasi pemindai dan konversi universal QR Code menjadi teks, URL, konfigurasi Wi-Fi, kontak vCard, email, SMS, dan payload JSON secara instan di browser.">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="favicon.svg">

  <!-- Anti-FOUC Theme Detection -->
  <script>
    (function() {
      try {
        const savedTheme = localStorage.getItem('theme');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (savedTheme === 'dark' || (!savedTheme && systemPrefersDark)) {
          document.documentElement.classList.add('dark');
          document.documentElement.setAttribute('data-theme', 'dark');
        } else {
          document.documentElement.classList.remove('dark');
          document.documentElement.setAttribute('data-theme', 'light');
        }
      } catch (e) {}
    })();
  </script>

  <!-- Typography: Plus Jakarta Sans & JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- jsQR Multi-Pass QR Code Reader & QRCode Generator -->
  <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

  <style>
    /* ==========================================================================
       Minimalist UI Design System - Tokens & Dual-Mode Variables
       ========================================================================== */
    :root {
      --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      --font-mono: 'JetBrains Mono', monospace;

      /* Colors - Light Theme */
      --bg-page: #FAFAFA;
      --bg-surface: #FFFFFF;
      --bg-surface-subtle: #F4F4F5;
      --border-subtle: #E4E4E7;
      --border-focus: #18181B;
      --text-main: #09090B;
      --text-muted: #71717A;
      --text-faint: #A1A1AA;
      
      --accent: #18181B;
      --accent-hover: #27272A;
      --accent-fg: #FFFFFF;

      --badge-accent-bg: #F4F4F5;
      --badge-accent-fg: #18181B;
      --badge-success-bg: rgba(16, 185, 129, 0.1);
      --badge-success-fg: #10B981;
      --badge-info-bg: rgba(59, 130, 246, 0.1);
      --badge-info-fg: #3B82F6;
      --badge-warning-bg: rgba(245, 158, 11, 0.1);
      --badge-warning-fg: #F59E0B;

      --radius-sm: 6px;
      --radius-md: 10px;
      --radius-lg: 14px;
      --radius-full: 9999px;

      --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.04);
      --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.05);
      --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.06);
    }

    [data-theme="dark"], html.dark {
      --bg-page: #09090B;
      --bg-surface: #121215;
      --bg-surface-subtle: #1C1C21;
      --border-subtle: #27272A;
      --border-focus: #FAFAFA;
      --text-main: #FAFAFA;
      --text-muted: #A1A1AA;
      --text-faint: #71717A;

      --accent: #FAFAFA;
      --accent-hover: #E4E4E7;
      --accent-fg: #09090B;

      --badge-accent-bg: #27272A;
      --badge-accent-fg: #FAFAFA;
      --badge-success-bg: rgba(52, 211, 153, 0.15);
      --badge-success-fg: #34D399;
      --badge-info-bg: rgba(96, 165, 250, 0.15);
      --badge-info-fg: #60A5FA;
      --badge-warning-bg: rgba(251, 191, 36, 0.15);
      --badge-warning-fg: #FBBF24;

      --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.4);
      --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.4);
      --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.5);
    }

    /* Base Reset */
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: var(--font-sans);
      background-color: var(--bg-page);
      color: var(--text-main);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      transition: background-color 0.2s ease, color 0.2s ease;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .container {
      width: 100%;
      max-width: 1080px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Header */
    .header {
      border-bottom: 1px solid var(--border-subtle);
      background: var(--bg-surface);
      position: sticky;
      top: 0;
      z-index: 100;
      backdrop-filter: blur(12px);
    }

    .header-inner {
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      color: var(--text-main);
    }

    .brand-icon {
      width: 32px;
      height: 32px;
      background: var(--accent);
      color: var(--accent-fg);
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 0.875rem;
    }

    .brand-text {
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: -0.01em;
    }

    .brand-tag {
      font-size: 0.6875rem;
      font-weight: 600;
      padding: 2px 6px;
      border-radius: 4px;
      background: var(--bg-surface-subtle);
      color: var(--text-muted);
      border: 1px solid var(--border-subtle);
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .btn-theme-toggle {
      background: var(--bg-surface-subtle);
      border: 1px solid var(--border-subtle);
      color: var(--text-main);
      width: 36px;
      height: 36px;
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .btn-theme-toggle:hover {
      border-color: var(--border-focus);
    }

    /* Hero */
    .hero {
      padding: 40px 0 28px;
      text-align: center;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 12px;
      background: var(--badge-info-bg);
      color: var(--badge-info-fg);
      border-radius: var(--radius-full);
      font-size: 0.75rem;
      font-weight: 600;
      margin-bottom: 16px;
    }

    .hero-title {
      font-size: 2.25rem;
      font-weight: 800;
      letter-spacing: -0.03em;
      line-height: 1.2;
      margin-bottom: 12px;
    }

    .hero-desc {
      font-size: 1rem;
      color: var(--text-muted);
      max-width: 660px;
      margin: 0 auto 24px;
    }

    /* Cards */
    .card {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 24px;
      box-shadow: var(--shadow-sm);
      margin-bottom: 24px;
    }

    .card-title {
      font-size: 1.125rem;
      font-weight: 700;
      letter-spacing: -0.01em;
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 16px;
    }

    /* Dropzone Upload */
    .dropzone {
      border: 2px dashed var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 48px 24px;
      text-align: center;
      background: var(--bg-surface-subtle);
      cursor: pointer;
      transition: all 0.2s ease;
      position: relative;
    }

    .dropzone:hover, .dropzone.dragover {
      border-color: var(--border-focus);
      background: var(--bg-surface);
    }

    .dropzone-icon {
      width: 56px;
      height: 56px;
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
      color: var(--text-main);
    }

    .dropzone-title {
      font-size: 1.125rem;
      font-weight: 700;
      margin-bottom: 6px;
    }

    .dropzone-desc {
      font-size: 0.875rem;
      color: var(--text-muted);
      margin-bottom: 20px;
    }

    .dropzone-actions {
      display: flex;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    /* Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 10px 18px;
      font-size: 0.875rem;
      font-weight: 600;
      font-family: var(--font-sans);
      border-radius: var(--radius-md);
      cursor: pointer;
      text-decoration: none;
      transition: all 0.15s ease;
      border: 1px solid transparent;
    }

    .btn-accent {
      background: var(--accent);
      color: var(--accent-fg);
      border-color: var(--accent);
    }

    .btn-accent:hover {
      opacity: 0.9;
    }

    .btn-secondary {
      background: var(--bg-surface);
      border-color: var(--border-subtle);
      color: var(--text-main);
    }

    .btn-secondary:hover {
      border-color: var(--border-focus);
    }

    /* Preset Chips */
    .presets-container {
      margin-top: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 8px;
    }

    .preset-chip {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      color: var(--text-muted);
      font-size: 0.75rem;
      font-weight: 500;
      padding: 5px 12px;
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .preset-chip:hover {
      color: var(--text-main);
      border-color: var(--border-focus);
    }

    /* Results Grid */
    .main-grid {
      display: grid;
      grid-template-columns: 0.9fr 1.1fr;
      gap: 24px;
      margin-bottom: 32px;
      align-items: start;
    }

    @media (max-width: 860px) {
      .main-grid {
        grid-template-columns: 1fr;
      }
    }

    .preview-image-box {
      background: #FFFFFF;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 16px;
      text-align: center;
      min-height: 220px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }

    .preview-image-box img {
      max-width: 100%;
      max-height: 240px;
      object-fit: contain;
      border-radius: 4px;
    }

    .result-textarea {
      width: 100%;
      min-height: 160px;
      padding: 14px;
      font-family: var(--font-mono);
      font-size: 0.875rem;
      line-height: 1.5;
      background: var(--bg-surface-subtle);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      color: var(--text-main);
      resize: vertical;
      outline: none;
    }

    .result-meta {
      display: flex;
      justify-content: space-between;
      margin-top: 10px;
      font-size: 0.75rem;
      color: var(--text-muted);
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 8px;
      border-radius: var(--radius-sm);
      font-size: 0.75rem;
      font-weight: 600;
      background: var(--badge-accent-bg);
      color: var(--badge-accent-fg);
    }

    .badge-success {
      background: var(--badge-success-bg);
      color: var(--badge-success-fg);
    }

    .badge-info {
      background: var(--badge-info-bg);
      color: var(--badge-info-fg);
    }

    .badge-warning {
      background: var(--badge-warning-bg);
      color: var(--badge-warning-fg);
    }

    .smart-card {
      margin-top: 14px;
      padding: 14px;
      border-radius: var(--radius-md);
      background: var(--bg-surface-subtle);
      border: 1px solid var(--border-subtle);
      font-size: 0.8125rem;
    }

    .smart-card-row {
      display: flex;
      justify-content: space-between;
      padding: 4px 0;
      border-bottom: 1px dashed var(--border-subtle);
    }

    .smart-card-row:last-child {
      border-bottom: none;
    }

    /* Format Info Table */
    table.format-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.8125rem;
      margin-top: 12px;
    }

    table.format-table th, table.format-table td {
      padding: 10px 12px;
      border: 1px solid var(--border-subtle);
      text-align: left;
    }

    table.format-table th {
      background: var(--bg-surface-subtle);
      font-weight: 700;
      color: var(--text-muted);
    }

    /* Camera Modal */
    .camera-modal {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.75);
      backdrop-filter: blur(4px);
      z-index: 999;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .camera-modal.active {
      display: flex;
    }

    .camera-box {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 24px;
      max-width: 500px;
      width: 100%;
      text-align: center;
    }

    .camera-box video {
      width: 100%;
      border-radius: var(--radius-md);
      background: #000000;
      margin-bottom: 16px;
    }

    /* Toast */
    .toast-box {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 1000;
      pointer-events: none;
    }

    .toast-msg {
      background: var(--accent);
      color: var(--accent-fg);
      padding: 10px 18px;
      border-radius: var(--radius-md);
      font-size: 0.8125rem;
      font-weight: 600;
      box-shadow: var(--shadow-lg);
      margin-top: 8px;
      transform: translateY(20px);
      opacity: 0;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .toast-msg.show {
      transform: translateY(0);
      opacity: 1;
    }

    /* Footer */
    .footer {
      margin-top: auto;
      border-top: 1px solid var(--border-subtle);
      background: var(--bg-surface);
      padding: 24px 0;
      text-align: center;
      font-size: 0.8125rem;
      color: var(--text-muted);
    }

    /* Ecosystem Tools Grid */
    .tools-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 14px;
      margin-top: 14px;
    }

    .tool-card {
      display: block;
      padding: 16px;
      background: var(--bg-surface-subtle);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      text-decoration: none;
      color: var(--text-main);
      transition: all 0.15s ease;
    }

    .tool-card:hover {
      border-color: var(--border-focus);
      background: var(--bg-surface);
      transform: translateY(-2px);
      box-shadow: var(--shadow-sm);
    }

    .tool-card.active {
      border-color: var(--text-main);
      background: var(--bg-surface);
      box-shadow: var(--shadow-sm);
    }

    .d-none {
      display: none !important;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header class="header">
    <div class="container header-inner">
      <a href="index.php" class="brand">
        <img src="favicon.svg" alt="QR Code Icon" width="32" height="32" style="width: 32px; height: 32px; border-radius: var(--radius-sm); display: block;">
        <div>
          <div class="brand-text">Konversi QR Code ke Teks</div>
        </div>
        <span class="brand-tag">Universal Inspector</span>
      </a>

      <div class="nav-actions">
        <button type="button" class="btn-theme-toggle" id="btn-theme-toggle" title="Ganti Tema">
          <svg id="theme-icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
          <svg id="theme-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
      </div>
    </div>
  </header>

  <!-- Hero -->
  <div class="container">
    <section class="hero">
      <div class="hero-badge">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
        Universal QR Code Decoder &amp; Data Inspector
      </div>
      <h1 class="hero-title">Ekstrak &amp; Dekode Semua Jenis QR Code</h1>
      <p class="hero-desc">
        Mendukung konversi instan gambar QR Code menjadi teks, URL tautan, konfigurasi Wi-Fi otomatis, kontak digital vCard, email, SMS, geolokasi, hingga data terstruktur JSON.
      </p>
    </section>

    <!-- Upload Box Card -->
    <section class="card">
      <div class="dropzone" id="dropzone">
        <input type="file" id="file-input" accept="image/*" style="display: none;">
        
        <div class="dropzone-icon">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        </div>

        <h2 class="dropzone-title">Seret &amp; Lepaskan Gambar QR Code di Sini</h2>
        <p class="dropzone-desc">Mendukung file PNG, JPG, JPEG, WEBP, GIF, SVG, atau langsung tekan <strong>Ctrl + V</strong> untuk menempel screenshot.</p>

        <div class="dropzone-actions">
          <button type="button" class="btn btn-accent" id="btn-browse-file">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
            Pilih Berkas Gambar
          </button>
          <button type="button" class="btn btn-secondary" id="btn-paste-clipboard">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/></svg>
            Tempel Clipboard (Ctrl+V)
          </button>
          <button type="button" class="btn btn-secondary" id="btn-open-camera">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
            Pindai via Kamera
          </button>
        </div>
      </div>

      <!-- Preset QR Codes for Fast Testing -->
      <div class="presets-container">
        <span style="font-size: 0.75rem; color: var(--text-muted);">Uji Coba Cepat:</span>
        <button type="button" class="preset-chip" data-sample="url">URL (https://github.com)</button>
        <button type="button" class="preset-chip" data-sample="wifi">Wi-Fi (WIFI:S:Kantor_Office;P:rahasia123;;)</button>
        <button type="button" class="preset-chip" data-sample="vcard">vCard Kontak Digital</button>
        <button type="button" class="preset-chip" data-sample="wa">WhatsApp Chat Link</button>
        <button type="button" class="preset-chip" data-sample="json">Data JSON API</button>
      </div>
    </section>

    <!-- Result Section Grid -->
    <main class="main-grid" id="result-section" style="display: none;">
      
      <!-- Left Column: Image Preview & Smart Inspector -->
      <section class="card" style="margin-bottom: 0;">
        <h2 class="card-title">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
          Preview Gambar QR
        </h2>

        <div class="preview-image-box">
          <img id="image-preview" src="" alt="QR Code Preview">
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
          <span class="badge badge-success" id="badge-status">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            QR Terdeteksi
          </span>
          <button type="button" class="btn btn-secondary" style="font-size: 0.75rem; padding: 4px 10px;" id="btn-reset">
            Bersihkan
          </button>
        </div>

        <!-- Smart Card: Tautan URL -->
        <div class="smart-card d-none" id="smart-url-card">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
            <span style="font-weight: 700;">Tautan Website / URL</span>
            <a href="#" target="_blank" class="btn btn-accent" style="font-size: 0.75rem; padding: 4px 10px;" id="btn-open-url">
              Buka URL
            </a>
          </div>
          <div style="color: var(--text-muted); word-break: break-all;" id="smart-url-text">-</div>
        </div>

        <!-- Smart Card: Wi-Fi -->
        <div class="smart-card d-none" id="smart-wifi-card">
          <div style="font-weight: 700; margin-bottom: 8px;">Konfigurasi Jaringan Wi-Fi</div>
          <div class="smart-card-row"><span>Nama SSID:</span><strong id="wifi-ssid">-</strong></div>
          <div class="smart-card-row"><span>Kata Sandi:</span><strong id="wifi-password">-</strong></div>
          <div class="smart-card-row"><span>Keamanan:</span><span id="wifi-type">WPA/WPA2</span></div>
          <div style="margin-top: 10px;">
            <button type="button" class="btn btn-secondary" style="font-size: 0.75rem; width: 100%;" id="btn-copy-wifi-pass">
              Salin Kata Sandi Wi-Fi
            </button>
          </div>
        </div>

        <!-- Smart Card: vCard Kontak -->
        <div class="smart-card d-none" id="smart-vcard-card">
          <div style="font-weight: 700; margin-bottom: 8px;">Kontak Digital (vCard)</div>
          <div class="smart-card-row"><span>Nama:</span><strong id="vcard-name">-</strong></div>
          <div class="smart-card-row"><span>Telepon:</span><span id="vcard-tel">-</span></div>
          <div class="smart-card-row"><span>Email:</span><span id="vcard-email">-</span></div>
          <div class="smart-card-row"><span>Organisasi:</span><span id="vcard-org">-</span></div>
        </div>

        <!-- Smart Card: Komunikasi (Email / Telp / WA) -->
        <div class="smart-card d-none" id="smart-comm-card">
          <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
              <span style="font-weight: 700;" id="comm-title">Aksi Cepat</span>
              <div style="color: var(--text-muted); font-size: 0.75rem;" id="comm-desc">-</div>
            </div>
            <a href="#" target="_blank" class="btn btn-accent" style="font-size: 0.75rem; padding: 6px 12px;" id="btn-comm-action">
              Buka
            </a>
          </div>
        </div>

      </section>

      <!-- Right Column: Extracted Raw Text & JSON -->
      <section class="card" style="margin-bottom: 0;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
          <h2 class="card-title" style="margin-bottom: 0;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            Teks Hasil Ekstraksi
          </h2>
          <span class="badge badge-info" id="type-badge">Text</span>
        </div>

        <textarea class="result-textarea" id="decoded-text" readonly placeholder="Teks QR Code akan tampil di sini..."></textarea>

        <div class="result-meta">
          <span id="char-count">0 karakter</span>
          <span id="byte-count">0 bytes</span>
        </div>

        <div style="margin-top: 16px; display: grid; grid-template-columns: 1fr; gap: 8px;">
          <button type="button" class="btn btn-accent" id="btn-copy-text" style="padding: 10px 16px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
            Salin Teks ke Clipboard
          </button>
        </div>
      </section>

    </main>

    <!-- Section: Supported QR Types Table -->
    <section class="card">
      <h2 class="card-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        Format &amp; Tipe QR Code yang Didukung
      </h2>
      <p style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 12px;">
        Aplikasi mengenali dan mengekstrak payload QR Code secara komprehensif:
      </p>

      <table class="format-table">
        <thead>
          <tr>
            <th style="width: 140px;">Tipe Konten</th>
            <th style="width: 160px;">Format Prefix</th>
            <th>Fungsi &amp; Penanganan Cerdas</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Tautan Website</strong></td>
            <td class="font-mono"><code>https://</code>, <code>http://</code></td>
            <td>Verifikasi tautan web dan tombol navigasi langsung buka URL.</td>
          </tr>
          <tr>
            <td><strong>Jaringan Wi-Fi</strong></td>
            <td class="font-mono"><code>WIFI:S:...;P:...;</code></td>
            <td>Membaca SSID, password, tipe enkripsi WPA/WEP, dan tombol salin password.</td>
          </tr>
          <tr>
            <td><strong>Kontak Digital</strong></td>
            <td class="font-mono"><code>BEGIN:VCARD</code>, <code>MECARD:</code></td>
            <td>Mengurai detail nama, nomor telepon, alamat email, dan perusahaan.</td>
          </tr>
          <tr>
            <td><strong>WhatsApp &amp; Pesan</strong></td>
            <td class="font-mono"><code>wa.me/</code>, <code>smsto:</code></td>
            <td>Tombol pintasan langsung membuka chat WhatsApp atau kirim SMS.</td>
          </tr>
          <tr>
            <td><strong>Data JSON / Token</strong></td>
            <td class="font-mono"><code>{ ... }</code>, <code>[ ... ]</code></td>
            <td>Mendeteksi payload data terstruktur REST API, token JWT, dan string base64.</td>
          </tr>
          <tr>
            <td><strong>Teks Bebas</strong></td>
            <td class="font-mono">Plain Text</td>
            <td>Kode voucher, serial number, catatan, dan pesan alfanumerik.</td>
          </tr>
        </tbody>
      </table>
    </section>

    <!-- Section: Ekosistem Alat Terkait -->
    <section class="card">
      <div class="card-header">
        <div>
          <h2 class="card-title" style="margin-bottom: 4px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
            Ekosistem Alat Pembayaran &amp; Pemindai Kode
          </h2>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 0;">
            Koleksi aplikasi open-source pelengkap dari DAWN WEBDEV untuk integrasi pembayaran dan decoding kode batang.
          </p>
        </div>
      </div>

      <div class="tools-grid">
        <!-- Tool 1: QRIS Generator -->
        <a href="../php-qris-statis-ke-dinamis/" class="tool-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
            <span style="font-weight: 700; font-size: 0.875rem;">PHP QRIS Dinamis</span>
            <span style="font-size: 0.6875rem; color: var(--text-muted); font-weight: 600;">Buka &rarr;</span>
          </div>
          <p style="font-size: 0.75rem; color: var(--text-muted); line-height: 1.4; margin-bottom: 0;">
            Generator &amp; konversi QRIS statis ke dinamis dengan injeksi nominal, biaya admin, dan render Endroid PNG/SVG/WebP.
          </p>
        </a>

        <!-- Tool 2: QRIS to Text -->
        <a href="../konversi-qris-ke-teks/" class="tool-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
            <span style="font-weight: 700; font-size: 0.875rem;">Konversi QRIS ke Teks</span>
            <span style="font-size: 0.6875rem; color: var(--text-muted); font-weight: 600;">Buka &rarr;</span>
          </div>
          <p style="font-size: 0.75rem; color: var(--text-muted); line-height: 1.4; margin-bottom: 0;">
            Scanner gambar QRIS, pembaca payload mentah, validasi checksum CRC-16, dan inspeksi rincian tag EMVCo TLV.
          </p>
        </a>

        <!-- Tool 3: QR Code to Text (Active) -->
        <div class="tool-card active">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
            <span style="font-weight: 700; font-size: 0.875rem;">Konversi QR Code ke Teks</span>
            <span class="badge badge-success" style="font-size: 0.6875rem;">Sedang Dibuka</span>
          </div>
          <p style="font-size: 0.75rem; color: var(--text-muted); line-height: 1.4; margin-bottom: 0;">
            Universal scanner QR Code untuk membaca link URL, konfigurasi Wi-Fi, kontak vCard, chat WhatsApp, dan teks.
          </p>
        </div>

        <!-- Tool 4: Barcode to Text -->
        <a href="../konversi-barcode-ke-teks/" class="tool-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
            <span style="font-weight: 700; font-size: 0.875rem;">Konversi Barcode ke Teks</span>
            <span style="font-size: 0.6875rem; color: var(--text-muted); font-weight: 600;">Buka &rarr;</span>
          </div>
          <p style="font-size: 0.75rem; color: var(--text-muted); line-height: 1.4; margin-bottom: 0;">
            Multi-format barcode decoder untuk kode batang 1D (EAN-13, Code 128, UPC, Code 39) dan 2D matrix.
          </p>
        </a>
      </div>
    </section>

  </div>

  <!-- Camera Scanner Modal -->
  <div class="camera-modal" id="camera-modal">
    <div class="camera-box">
      <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 12px;">Pindai QR Code via Kamera</h3>
      <video id="camera-video" playsinline></video>
      <div style="display: flex; gap: 8px;">
        <button type="button" class="btn btn-secondary" style="width: 100%;" id="btn-close-camera">Tutup</button>
      </div>
    </div>
  </div>

  <!-- Toast Box -->
  <div class="toast-box" id="toast-container"></div>

  <!-- Hidden Canvas for Image Processing -->
  <canvas id="qr-canvas" style="display: none;"></canvas>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <p style="margin-bottom: 6px;">
        <strong>Konversi QR Code ke Teks</strong> &copy; <?php echo date('Y'); ?> 
        <a href="https://github.com/fajsenug" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: underline; font-weight: 600;">DAWN WEBDEV</a>. 
        Lisensi MIT.
      </p>
      <p style="margin-bottom: 8px;">Proses decoding berjalan 100% instan di browser tanpa mengunggah berkas gambar ke server.</p>
      <p style="margin-bottom: 0;">
        <a href="https://github.com/fajsenug/konversi-qrcode-ke-teks" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; color: var(--text-muted); text-decoration: none; font-size: 0.75rem; font-weight: 600;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
          GitHub Repository
        </a>
      </p>
    </div>
  </footer>

  <!-- JavaScript Decoder Logic -->
  <script>
    (function () {
      'use strict';

      // --- Theme Manager ---
      const ThemeManager = {
        STORAGE_KEY: 'theme',
        init() {
          this.applyTheme(this.getTheme(), false);
          window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem(this.STORAGE_KEY)) {
              this.applyTheme(e.matches ? 'dark' : 'light', false);
            }
          });
          const toggleBtn = document.getElementById('btn-theme-toggle');
          if (toggleBtn) {
            toggleBtn.addEventListener('click', () => this.toggle());
          }
        },
        getTheme() {
          return localStorage.getItem(this.STORAGE_KEY) ||
            (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        },
        applyTheme(theme, save = true) {
          const root = document.documentElement;
          const sunIcon = document.getElementById('theme-icon-sun');
          const moonIcon = document.getElementById('theme-icon-moon');
          
          if (theme === 'dark') {
            root.classList.add('dark');
            root.setAttribute('data-theme', 'dark');
            if (sunIcon) sunIcon.style.display = 'block';
            if (moonIcon) moonIcon.style.display = 'none';
          } else {
            root.classList.remove('dark');
            root.setAttribute('data-theme', 'light');
            if (sunIcon) sunIcon.style.display = 'none';
            if (moonIcon) moonIcon.style.display = 'block';
          }
          if (save) localStorage.setItem(this.STORAGE_KEY, theme);
        },
        toggle() {
          const newTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
          this.applyTheme(newTheme, true);
        }
      };

      // Toast Notification Helper
      function showToast(message) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = 'toast-msg';
        toast.textContent = message;
        container.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 10);
        setTimeout(() => {
          toast.classList.remove('show');
          setTimeout(() => toast.remove(), 250);
        }, 2200);
      }

      const canvas = document.getElementById('qr-canvas');
      const ctx = canvas.getContext('2d', { willReadFrequently: true });
      let lastDecodedText = '';

      // Decode Image from File / Blob
      function decodeImageFile(file) {
        if (!file || !file.type.startsWith('image/')) {
          showToast('Silakan pilih berkas gambar yang valid.');
          return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
          const img = new Image();
          img.onload = function () {
            document.getElementById('image-preview').src = e.target.result;
            processImageDecode(img);
          };
          img.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }

      // Multi-pass Canvas Decoder
      function processImageDecode(imageEl) {
        canvas.width = imageEl.naturalWidth || imageEl.width;
        canvas.height = imageEl.naturalHeight || imageEl.height;
        ctx.drawImage(imageEl, 0, 0);

        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        
        // Pass 1: Standard jsQR
        let code = jsQR(imageData.data, imageData.width, imageData.height, {
          inversionAttempts: "attemptBoth"
        });

        // Pass 2: Fallback Grayscale / Contrast Boost if needed
        if (!code) {
          const data = imageData.data;
          for (let i = 0; i < data.length; i += 4) {
            const avg = (data[i] * 0.299 + data[i + 1] * 0.587 + data[i + 2] * 0.114);
            const val = avg > 128 ? 255 : 0;
            data[i] = val;
            data[i + 1] = val;
            data[i + 2] = val;
          }
          code = jsQR(data, imageData.width, imageData.height, {
            inversionAttempts: "attemptBoth"
          });
        }

        if (code && code.data) {
          handleDecodeSuccess(code.data);
        } else {
          handleDecodeFailure();
        }
      }

      // Smart Parser for Different QR Types
      function inspectQrData(text) {
        const smartUrlCard = document.getElementById('smart-url-card');
        const smartWifiCard = document.getElementById('smart-wifi-card');
        const smartVcardCard = document.getElementById('smart-vcard-card');
        const smartCommCard = document.getElementById('smart-comm-card');
        const typeBadge = document.getElementById('type-badge');

        // Hide all smart cards first
        smartUrlCard.classList.add('d-none');
        smartWifiCard.classList.add('d-none');
        smartVcardCard.classList.add('d-none');
        smartCommCard.classList.add('d-none');

        // 1. Wi-Fi
        if (text.startsWith('WIFI:') || text.startsWith('wifi:')) {
          typeBadge.innerText = 'Wi-Fi Network';
          typeBadge.className = 'badge badge-warning';

          const ssidMatch = text.match(/S:([^;]+)/i);
          const passMatch = text.match(/P:([^;]+)/i);
          const typeMatch = text.match(/T:([^;]+)/i);

          const ssid = ssidMatch ? ssidMatch[1] : '(Tidak ada)';
          const pass = passMatch ? passMatch[1] : '(Tanpa Kata Sandi)';
          const type = typeMatch ? typeMatch[1] : 'WPA/WPA2';

          document.getElementById('wifi-ssid').innerText = ssid;
          document.getElementById('wifi-password').innerText = pass;
          document.getElementById('wifi-type').innerText = type;

          document.getElementById('btn-copy-wifi-pass').onclick = function () {
            if (passMatch && passMatch[1]) {
              navigator.clipboard.writeText(passMatch[1]);
              showToast('Kata sandi Wi-Fi disalin!');
            } else {
              showToast('Jaringan ini tidak memiliki kata sandi.');
            }
          };

          smartWifiCard.classList.remove('d-none');
          return;
        }

        // 2. vCard / MeCard
        if (text.includes('BEGIN:VCARD') || text.startsWith('MECARD:')) {
          typeBadge.innerText = 'vCard Contact';
          typeBadge.className = 'badge badge-info';

          let name = '';
          let tel = '';
          let email = '';
          let org = '';

          const fnMatch = text.match(/FN:([^\r\n]+)/i) || text.match(/N:([^\r\n;]+)/i);
          if (fnMatch) name = fnMatch[1];

          const telMatch = text.match(/TEL(?:[^:]*):([^\r\n]+)/i);
          if (telMatch) tel = telMatch[1];

          const emailMatch = text.match(/EMAIL(?:[^:]*):([^\r\n]+)/i);
          if (emailMatch) email = emailMatch[1];

          const orgMatch = text.match(/ORG:([^\r\n]+)/i);
          if (orgMatch) org = orgMatch[1];

          document.getElementById('vcard-name').innerText = name || '(Tanpa Nama)';
          document.getElementById('vcard-tel').innerText = tel || '-';
          document.getElementById('vcard-email').innerText = email || '-';
          document.getElementById('vcard-org').innerText = org || '-';

          smartVcardCard.classList.remove('d-none');
          return;
        }

        // 3. WhatsApp Link
        if (text.includes('wa.me/') || text.includes('api.whatsapp.com/')) {
          typeBadge.innerText = 'WhatsApp Link';
          typeBadge.className = 'badge badge-success';

          document.getElementById('comm-title').innerText = 'Pesan WhatsApp';
          document.getElementById('comm-desc').innerText = 'Tautan obrolan langsung WhatsApp';
          document.getElementById('btn-comm-action').href = text;
          document.getElementById('btn-comm-action').innerText = 'Buka WhatsApp';

          smartCommCard.classList.remove('d-none');
          return;
        }

        // 4. Email (mailto:)
        if (text.startsWith('mailto:')) {
          typeBadge.innerText = 'Email Direct';
          typeBadge.className = 'badge badge-info';

          document.getElementById('comm-title').innerText = 'Kirim Email';
          document.getElementById('comm-desc').innerText = text.replace('mailto:', '');
          document.getElementById('btn-comm-action').href = text;
          document.getElementById('btn-comm-action').innerText = 'Tulis Email';

          smartCommCard.classList.remove('d-none');
          return;
        }

        // 5. Telephone (tel:)
        if (text.startsWith('tel:')) {
          typeBadge.innerText = 'Phone Call';
          typeBadge.className = 'badge badge-info';

          document.getElementById('comm-title').innerText = 'Panggilan Telepon';
          document.getElementById('comm-desc').innerText = text.replace('tel:', '');
          document.getElementById('btn-comm-action').href = text;
          document.getElementById('btn-comm-action').innerText = 'Panggil';

          smartCommCard.classList.remove('d-none');
          return;
        }

        // 6. Web URL (http:// or https://)
        if (text.startsWith('http://') || text.startsWith('https://')) {
          typeBadge.innerText = 'Website URL';
          typeBadge.className = 'badge badge-success';

          document.getElementById('smart-url-text').innerText = text;
          document.getElementById('btn-open-url').href = text;

          smartUrlCard.classList.remove('d-none');
          return;
        }

        // 7. JSON
        if ((text.startsWith('{') && text.endsWith('}')) || (text.startsWith('[') && text.endsWith(']'))) {
          try {
            JSON.parse(text);
            typeBadge.innerText = 'JSON Data';
            typeBadge.className = 'badge badge-info';
            return;
          } catch (e) {}
        }

        // Default: Plain text
        typeBadge.innerText = 'Plain Text';
        typeBadge.className = 'badge badge-accent';
      }

      function handleDecodeSuccess(text) {
        lastDecodedText = text;
        const resultSection = document.getElementById('result-section');
        resultSection.style.display = 'grid';

        const textarea = document.getElementById('decoded-text');
        textarea.value = text;

        // Stats
        document.getElementById('char-count').innerText = `${text.length} karakter`;
        document.getElementById('byte-count').innerText = `${new Blob([text]).size} bytes`;

        inspectQrData(text);

        showToast('QR Code berhasil didekode!');
        resultSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }

      function handleDecodeFailure() {
        const resultSection = document.getElementById('result-section');
        resultSection.style.display = 'grid';
        document.getElementById('decoded-text').value = 'Tidak ada QR Code yang terdeteksi pada gambar ini. Pastikan gambar memiliki kontras tinggi dan tidak blur.';
        document.getElementById('char-count').innerText = '0 karakter';
        document.getElementById('byte-count').innerText = '0 bytes';
        document.getElementById('type-badge').innerText = 'Tidak Terdeteksi';
        document.getElementById('type-badge').className = 'badge';

        document.getElementById('smart-url-card').classList.add('d-none');
        document.getElementById('smart-wifi-card').classList.add('d-none');
        document.getElementById('smart-vcard-card').classList.add('d-none');
        document.getElementById('smart-comm-card').classList.add('d-none');

        showToast('Gagal memindai QR Code. Coba gambar lain.');
      }

      // Generate Preset Sample QR
      function renderQrLocally(payload) {
        const previewImg = document.getElementById('image-preview');
        try {
          if (typeof QRCode !== 'undefined') {
            const tempDiv = document.createElement('div');
            new QRCode(tempDiv, {
              text: payload,
              width: 250,
              height: 250,
              colorDark: "#000000",
              colorLight: "#ffffff",
              correctLevel: QRCode.CorrectLevel.M
            });
            setTimeout(() => {
              const qrCanvas = tempDiv.querySelector('canvas');
              if (qrCanvas) {
                previewImg.src = qrCanvas.toDataURL('image/png');
              } else {
                const qrImg = tempDiv.querySelector('img');
                if (qrImg) previewImg.src = qrImg.src;
              }
            }, 30);
          }
        } catch (e) {
          console.error('Local QR render error:', e);
        }
      }

      function loadSamplePreset(type) {
        let sampleData = 'https://github.com/fajsenug';
        if (type === 'wifi') sampleData = 'WIFI:S:Kantor_Office;T:WPA;P:rahasia123;;';
        if (type === 'vcard') sampleData = 'BEGIN:VCARD\nVERSION:3.0\nN:DAWN WEBDEV\nFN:DAWN WEBDEV\nORG:Software Solutions\nTEL:+6281234567890\nEMAIL:dev@dawnwebdev.com\nEND:VCARD';
        if (type === 'wa') sampleData = 'https://wa.me/6281234567890?text=Halo%20DAWN%20WEBDEV';
        if (type === 'json') sampleData = JSON.stringify({ status: "success", merchant: "DAWN WEBDEV", version: "2.0.0", active: true }, null, 2);

        renderQrLocally(sampleData);
        handleDecodeSuccess(sampleData);
      }

      // DOM Event Listeners
      document.addEventListener('DOMContentLoaded', () => {
        ThemeManager.init();

        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('file-input');
        const btnBrowse = document.getElementById('btn-browse-file');
        const btnPaste = document.getElementById('btn-paste-clipboard');
        const btnCopy = document.getElementById('btn-copy-text');
        const btnReset = document.getElementById('btn-reset');

        // File Dialog
        btnBrowse.addEventListener('click', (e) => {
          e.stopPropagation();
          fileInput.click();
        });

        dropzone.addEventListener('click', () => {
          fileInput.click();
        });

        fileInput.addEventListener('change', (e) => {
          if (e.target.files && e.target.files[0]) {
            decodeImageFile(e.target.files[0]);
          }
        });

        // Drag & Drop
        ['dragenter', 'dragover'].forEach(name => {
          dropzone.addEventListener(name, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('dragover');
          });
        });

        ['dragleave', 'drop'].forEach(name => {
          dropzone.addEventListener(name, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('dragover');
          });
        });

        dropzone.addEventListener('drop', (e) => {
          const dt = e.dataTransfer;
          if (dt.files && dt.files[0]) {
            decodeImageFile(dt.files[0]);
          }
        });

        // Global Paste (Ctrl+V)
        window.addEventListener('paste', (e) => {
          const items = (e.clipboardData || e.originalEvent.clipboardData).items;
          for (let item of items) {
            if (item.kind === 'file' && item.type.startsWith('image/')) {
              const file = item.getAsFile();
              decodeImageFile(file);
              showToast('Memproses gambar QR Code dari clipboard...');
              break;
            }
          }
        });

        // Paste Button
        btnPaste.addEventListener('click', async (e) => {
          e.stopPropagation();
          try {
            if (navigator.clipboard && navigator.clipboard.read) {
              const items = await navigator.clipboard.read();
              let found = false;
              for (const item of items) {
                for (const type of item.types) {
                  if (type.startsWith('image/')) {
                    const blob = await item.getType(type);
                    decodeImageFile(blob);
                    found = true;
                    showToast('Memproses gambar dari clipboard...');
                    break;
                  }
                }
              }
              if (!found) {
                showToast('Tidak ada gambar di clipboard. Tekan Ctrl+V pada keyboard.');
              }
            } else {
              showToast('Tekan Ctrl + V pada keyboard untuk menempelkan gambar.');
            }
          } catch (err) {
            showToast('Tekan Ctrl + V pada keyboard untuk menempelkan screenshot QR Code.');
          }
        });

        // Copy Text
        btnCopy.addEventListener('click', () => {
          const text = document.getElementById('decoded-text').value;
          if (!text || text.startsWith('Tidak ada QR Code')) {
            showToast('Belum ada teks QR yang bisa disalin.');
            return;
          }
          navigator.clipboard.writeText(text);
          showToast('Teks QR Code berhasil disalin ke clipboard!');
        });

        // Reset
        btnReset.addEventListener('click', () => {
          document.getElementById('result-section').style.display = 'none';
          document.getElementById('decoded-text').value = '';
          fileInput.value = '';
          showToast('Tampilan dibersihkan.');
        });

        // Preset Chips
        document.querySelectorAll('.preset-chip').forEach(btn => {
          btn.addEventListener('click', () => {
            loadSamplePreset(btn.getAttribute('data-sample'));
          });
        });

        // Camera Scanner Feature
        const cameraModal = document.getElementById('camera-modal');
        const cameraVideo = document.getElementById('camera-video');
        const btnOpenCamera = document.getElementById('btn-open-camera');
        const btnCloseCamera = document.getElementById('btn-close-camera');
        let cameraScanning = false;
        let videoStream = null;

        btnOpenCamera.addEventListener('click', async () => {
          try {
            videoStream = await navigator.mediaDevices.getUserMedia({
              video: { facingMode: 'environment' }
            });
            cameraVideo.srcObject = videoStream;
            cameraVideo.setAttribute('playsinline', true);
            cameraVideo.play();
            cameraModal.classList.add('active');
            cameraScanning = true;
            requestAnimationFrame(scanCameraFrame);
          } catch (err) {
            showToast('Gagal mengakses kamera: ' + (err.message || 'Izin ditolak'));
          }
        });

        function stopCamera() {
          cameraScanning = false;
          if (videoStream) {
            videoStream.getTracks().forEach(track => track.stop());
            videoStream = null;
          }
          cameraModal.classList.remove('active');
        }

        btnCloseCamera.addEventListener('click', stopCamera);
        cameraModal.addEventListener('click', (e) => {
          if (e.target === cameraModal) stopCamera();
        });

        function scanCameraFrame() {
          if (!cameraScanning) return;
          if (cameraVideo.readyState === cameraVideo.HAVE_ENOUGH_DATA) {
            canvas.height = cameraVideo.videoHeight;
            canvas.width = cameraVideo.videoWidth;
            ctx.drawImage(cameraVideo, 0, 0, canvas.width, canvas.height);
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const code = jsQR(imageData.data, imageData.width, imageData.height, {
              inversionAttempts: "attemptBoth",
            });
            if (code && code.data) {
              document.getElementById('image-preview').src = canvas.toDataURL('image/png');
              stopCamera();
              handleDecodeSuccess(code.data);
              return;
            }
          }
          requestAnimationFrame(scanCameraFrame);
        }
      });

    })();
  </script>
</body>
</html>
