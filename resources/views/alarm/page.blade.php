<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Alarm — {{ $unitConfig['label'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style id="app-styles">
        :root {
            --primary: #15a362;
            --primary-dark: #0d7a4a;
            --primary-soft: rgba(21, 163, 98, 0.12);
            --secondary: #334155;
            --accent: #facc15;
            --danger: #e11d48;
            --danger-soft: rgba(225, 29, 72, 0.12);
            --warning: #f59e0b;
            --info: #0ea5e9;
            --bg-body: #f1f5f9;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Header */
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
        }

        .navbar-brand .unit-tag {
            background-color: var(--primary);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .navbar-brand h1 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--secondary);
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .printer-status-pill {
            display: inline-flex;
            align-items: center;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 6px;
            background: #e2e8f0;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .printer-status-pill.connected {
            background: #e4f5ec;
            color: #0d7a4a;
            border-color: #86efac;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 9999px;
            background: #e2e8f0;
            color: #475569;
        }

        .status-pill.active {
            background: rgba(21, 163, 98, 0.15);
            color: var(--primary-dark);
        }

        .status-pill .indicator-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #94a3b8;
        }

        .status-pill.active .indicator-dot {
            background-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(21, 163, 98, 0.3);
            animation: pulse-dot 1.5s infinite;
        }

        @keyframes pulse-dot {
            0% { transform: scale(0.95); opacity: 0.8; }
            50% { transform: scale(1.2); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.8; }
        }

        /* Content Layout */
        .main-container {
            max-width: 1040px;
            width: 100%;
            margin: 24px auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            flex-grow: 1;
        }

        /* Banner Notification Status */
        .notif-banner {
            display: none;
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            color: var(--danger);
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            align-items: center;
            gap: 10px;
        }

        /* Action Toolbar */
        .toolbar-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }

        .toolbar-info h2 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 2px;
        }

        .toolbar-info p {
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        .toolbar-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            text-decoration: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-outline {
            background: #ffffff;
            border: 1px solid var(--border-color);
            color: var(--secondary);
        }

        .btn-outline:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        .btn-ack {
            background-color: var(--primary);
            color: #ffffff;
            padding: 6px 14px;
            font-size: 0.82rem;
            border-radius: 6px;
        }

        .btn-ack:hover {
            background-color: var(--primary-dark);
        }

        .btn-print-resep {
            background-color: #ffffff;
            color: #0f172a;
            border: 1px solid #94a3b8;
            border-radius: 6px;
            padding: 6px 12px;
            min-height: 34px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-print-resep:hover {
            background-color: #f1f5f9;
            border-color: #475569;
        }

        .btn-print-resep:focus-visible {
            outline: 2px solid var(--primary-dark);
            outline-offset: 2px;
        }

        .btn-pdf-resep {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #ffffff;
            color: #0d7a4a;
            border: 1px solid #0d7a4a;
            border-radius: 6px;
            padding: 6px 12px;
            min-height: 34px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-pdf-resep:hover {
            background-color: #e4f5ec;
            border-color: #095c37;
        }

        .btn-pdf-resep:focus-visible {
            outline: 2px solid var(--primary-dark);
            outline-offset: 2px;
        }

        .action-btn-group {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        @media (max-width: 640px) {
            .btn-print-resep,
            .btn-pdf-resep {
                min-height: 44px;
                padding: 8px 14px;
            }
        }


        /* Active Alarms Section */
        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .section-title h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--secondary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .counter-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--danger);
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 9999px;
            min-width: 22px;
        }

        .counter-badge.zero {
            background: #94a3b8;
        }

        /* Alarm Cards Grid / Container */
        .alarm-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .alarm-card {
            background: #ffffff;
            border: 2px solid var(--danger);
            border-radius: 10px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.08);
            animation: slide-in 0.25s ease-out;
            position: relative;
            overflow: hidden;
        }

        @keyframes slide-in {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alarm-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 6px;
            background-color: var(--danger);
        }

        .alarm-card-body {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .alarm-card-header {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .alarm-patient {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-main);
            margin-top: 2px;
        }

        .alarm-doctor {
            font-size: 0.84rem;
            font-weight: 500;
            color: var(--secondary);
        }

        .badge-jenis-rawat {
            display: inline-flex;
            align-items: center;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 4px;
            white-space: nowrap;
        }

        .badge-rawat-ralan {
            background: #e0f2fe;
            color: #0369a1;
        }

        .badge-rawat-ranap {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-rawat-default {
            background: #e2e8f0;
            color: #475569;
        }

        .badge-racikan {
            display: inline-flex;
            align-items: center;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 4px;
            background: #f3e8ff;
            color: #6b21a8;
            border: 1px solid #d8b4fe;
            white-space: nowrap;
        }

        .badge-revisi {
            display: inline-flex;
            align-items: center;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 4px;
            background: #ffedd5;
            color: #9a3412;
            border: 1px solid #fdba74;
            white-space: nowrap;
        }

        .badge-cell-group {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
        }

        .badge-status-arsip {
            display: inline-flex;
            align-items: center;
            font-size: 0.75rem;
            font-weight: 600;
            color: #334155;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 2px 8px;
            border-radius: 4px;
        }

        .history-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 12px;
        }

        .history-title-group {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .history-controls {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .history-control-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--secondary);
        }

        .history-date-input,
        .history-search-input {
            background: #ffffff;
            color: var(--text-main);
            border: 1px solid #94a3b8;
            border-radius: 6px;
            padding: 7px 10px;
            min-height: 36px;
            font-family: inherit;
            font-size: 0.82rem;
        }

        .history-search-input {
            min-width: 220px;
        }

        .history-date-input:focus-visible,
        .history-search-input:focus-visible,
        .btn-history-today:focus-visible,
        .btn-history-retry:focus-visible {
            outline: 2px solid var(--primary-dark);
            outline-offset: 2px;
        }

        .btn-history-today,
        .btn-history-retry {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #94a3b8;
            border-radius: 6px;
            padding: 7px 12px;
            min-height: 36px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-history-today:hover,
        .btn-history-retry:hover {
            background: #f1f5f9;
            border-color: #475569;
        }

        @media (max-width: 640px) {
            .history-date-input,
            .history-search-input,
            .btn-history-today,
            .btn-history-retry {
                min-height: 44px;
            }

            .history-search-input {
                width: 100%;
                min-width: 0;
            }
        }

        .alarm-code {
            font-size: 1.15rem;
            font-weight: 800;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: var(--danger);
            letter-spacing: 0.04em;
        }

        .alarm-badge-rawat {
            background: var(--bg-body);
            color: var(--secondary);
            font-size: 0.8rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 4px;
            border: 1px solid var(--border-color);
        }

        .alarm-time {
            font-size: 0.8rem;
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .alarm-desc {
            font-size: 0.88rem;
            color: #334155;
            font-weight: 500;
        }

        /* Empty State */
        .empty-state {
            background: #ffffff;
            border: 1px dashed var(--border-color);
            border-radius: 12px;
            padding: 40px 24px;
            text-align: center;
            color: var(--text-muted);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .empty-state .icon {
            font-size: 2.2rem;
            margin-bottom: 4px;
        }

        .empty-state h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--secondary);
        }

        .empty-state p {
            font-size: 0.85rem;
        }

        /* History Table */
        .history-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            margin-top: 10px;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            text-align: left;
        }

        .history-table th {
            background: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            padding: 10px 16px;
            border-bottom: 1px solid var(--border-color);
        }

        .history-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
        }

        .history-table tr:last-child td {
            border-bottom: none;
        }

        .badge-ack-done {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--primary-dark);
            background: var(--primary-soft);
            padding: 2px 8px;
            border-radius: 4px;
        }

    </style>
</head>
<body>
    <!-- Navbar -->
    <header class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">
            <span class="unit-tag">{{ $unitConfig['label'] }}</span>
            <h1>Portal Notifikasi Alarm RS Nirwana</h1>
        </a>

        <div class="navbar-actions">
            @if($unit === 'apotek')
                <div id="printer-status-pill" class="printer-status-pill" title="Status koneksi QZ Tray untuk cetak langsung">
                    Printer: Mode Browser
                </div>
            @endif
            <div id="polling-status-pill" class="status-pill active">
                <span class="indicator-dot"></span>
                <span id="polling-status-text">Monitoring Aktif ({{ (int)($pollInterval / 1000) }}s)</span>
            </div>
            <span id="clock-display" style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted); font-variant-numeric: tabular-nums;">--:--:--</span>
        </div>
    </header>

    <main class="main-container">
        <!-- Notification permission info banner -->
        <div id="notif-banner" class="notif-banner">
            <span>⚠️</span>
            <span id="notif-banner-text">Aktifkan notifikasi desktop agar permintaan baru tetap muncul saat Anda membuka Khanza.</span>
        </div>

        <!-- Toolbar card -->
        <div class="toolbar-card">
            <div class="toolbar-info">
                <h2>Monitoring & Notifikasi Desktop</h2>
                <p>Notifikasi Windows akan muncul di pojok kanan bawah saat ada permintaan baru. Klik notifikasi untuk langsung fokus ke portal alarm.</p>
            </div>
            <div class="toolbar-buttons">
                <button id="btn-test-sound" type="button" class="btn btn-outline" title="Tes audio lonceng notifikasi">
                    🔊 Tes Suara
                </button>
                <button id="btn-toggle-notif" type="button" class="btn btn-primary" title="Pengaturan notifikasi desktop">
                    🔔 Cek Izin Notifikasi
                </button>
            </div>
        </div>

        <!-- Active alarms container -->
        <section>
            <div class="section-title">
                <h3>
                    <span>Permintaan Memerlukan Perhatian</span>
                    <span id="active-counter" class="counter-badge {{ count($activeAlarms) > 0 ? '' : 'zero' }}">{{ count($activeAlarms) }}</span>
                </h3>
                <span id="last-poll-time" style="font-size: 0.78rem; color: var(--text-muted);">Diperbarui: baru saja</span>
            </div>

            <div id="alarm-list-container" class="alarm-list">
                @forelse($activeAlarms as $alarm)
                    <div class="alarm-card" id="alarm-card-{{ $alarm->id }}" data-alarm-id="{{ $alarm->id }}" data-kode-permintaan="{{ $alarm->kode_permintaan }}">
                        <div class="alarm-card-body">
                            <div class="alarm-card-header">
                                <span class="alarm-code">{{ $alarm->kode_permintaan }}</span>
                                <span class="alarm-badge-rawat">No. Rawat: {{ $alarm->no_rawat }}</span>
                                @php
                                    $rawatClass = match($alarm->jenis_rawat ?? '-') {
                                        'Ralan' => 'badge-rawat-ralan',
                                        'Ranap' => 'badge-rawat-ranap',
                                        default => 'badge-rawat-default',
                                    };
                                @endphp
                                <span class="badge-jenis-rawat {{ $rawatClass }}">{{ $alarm->jenis_rawat ?? '-' }}</span>
                                @if(! empty($alarm->is_racikan))
                                    <span class="badge-racikan">Racikan</span>
                                @endif
                                @if(($alarm->revisi_count ?? 0) > 0)
                                    <span class="badge-revisi">Tambahan Resep</span>
                                @endif
                            </div>
                            <div class="alarm-patient">{{ $alarm->nama_pasien ?? '-' }}</div>
                            <div class="alarm-doctor">Dokter: {{ $alarm->nama_dokter ?? '-' }}</div>
                            <div class="alarm-time">
                                🕒 Masuk: {{ $alarm->waktu_terdeteksi?->format('H:i:s') }} ({{ $alarm->waktu_terdeteksi?->diffForHumans() }})
                            </div>
                        </div>
                        <div class="action-btn-group">
                            @if($unit === 'apotek')
                                <button type="button" class="btn-pdf-resep" data-kode="{{ $alarm->kode_permintaan }}" onclick="downloadResepPdf(this.dataset.kode)">
                                    Simpan PDF
                                </button>
                            @endif
                            <button type="button" class="btn btn-ack" onclick="acknowledgeAlarm({{ $alarm->id }})">
                                ✓ Tandai Selesai
                            </button>
                        </div>
                    </div>
                @empty
                    <div id="empty-state-card" class="empty-state">
                        <div class="icon">✨</div>
                        <h4>Tidak ada permintaan baru</h4>
                        <p>Sistem siap. Halaman akan berbunyi dan menampilkan kartu merah saat order masuk.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Recent History Section -->
        <section style="margin-top: 10px;">
            <div class="history-header-bar">
                <div class="history-title-group">
                    <h3 id="history-section-heading" style="font-size: 0.98rem; color: var(--secondary);">
                        {{ $selectedDate === $todayDate ? 'Riwayat Permintaan Hari Ini' : 'Riwayat Permintaan Tanggal ' . \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}
                    </h3>
                    <span id="history-count-label" style="font-size: 0.78rem; color: var(--text-muted);">
                        Menampilkan {{ count($todayLogs) }} data (maksimal 300 per tanggal)
                    </span>
                </div>

                <div class="history-controls">
                    <label for="history-date-input" class="history-control-label">Tanggal:</label>
                    <input
                        type="date"
                        id="history-date-input"
                        class="history-date-input"
                        value="{{ $selectedDate }}"
                        max="{{ $todayDate }}"
                    >
                    <button
                        type="button"
                        id="btn-history-today"
                        class="btn-history-today"
                        style="{{ $selectedDate === $todayDate ? 'display: none;' : '' }}"
                    >
                        Hari Ini
                    </button>
                    <input
                        type="search"
                        id="history-search-input"
                        class="history-search-input"
                        placeholder="Cari pasien, dokter, kode..."
                        aria-label="Cari riwayat permintaan"
                    >
                </div>
            </div>

            <div class="history-card">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Permintaan</th>
                            <th>Nama Pasien</th>
                            <th>Dokter</th>
                            <th>Jenis Rawat</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Selesai</th>
                            <th>Status</th>
                            @if($unit === 'apotek')
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody id="history-tbody">
                        @forelse($todayLogs as $index => $log)
                            @php
                                $logRawatClass = match($log['jenis_rawat'] ?? '-') {
                                    'Ralan' => 'badge-rawat-ralan',
                                    'Ranap' => 'badge-rawat-ranap',
                                    default => 'badge-rawat-default',
                                };
                                $rowDomId = ! empty($log['id']) ? 'history-row-' . $log['id'] : 'history-row-kode-' . $index;
                            @endphp
                            <tr id="{{ $rowDomId }}">
                                <td>{{ $index + 1 }}</td>
                                <td style="font-family: monospace; font-weight: 600;">{{ $log['kode_permintaan'] }}</td>
                                <td style="font-weight: 600;">{{ $log['nama_pasien'] ?? '-' }}</td>
                                <td>{{ $log['nama_dokter'] ?? '-' }}</td>
                                <td>
                                    <div class="badge-cell-group">
                                        <span class="badge-jenis-rawat {{ $logRawatClass }}">{{ $log['jenis_rawat'] ?? '-' }}</span>
                                        @if(! empty($log['is_racikan']))
                                            <span class="badge-racikan">Racikan</span>
                                        @endif
                                        @if(($log['revisi_count'] ?? 0) > 0)
                                            <span class="badge-revisi">Tambahan Resep</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $log['waktu_masuk'] ?? '-' }}</td>
                                <td>{{ $log['waktu_selesai'] ?? '-' }}</td>
                                <td>
                                    @if(($log['status'] ?? '') === 'selesai')
                                        <span class="badge-ack-done">✓ Selesai</span>
                                    @elseif(($log['status'] ?? '') === 'menunggu')
                                        <span style="font-size: 0.75rem; font-weight: 600; color: var(--danger); background: var(--danger-soft); padding: 2px 8px; border-radius: 4px;">Menunggu</span>
                                    @else
                                        <span class="badge-status-arsip">Arsip</span>
                                    @endif
                                </td>
                                @if($unit === 'apotek')
                                    <td>
                                        <div class="action-btn-group">
                                            <button type="button" class="btn-print-resep" data-kode="{{ $log['kode_permintaan'] }}" onclick="printResep(this.dataset.kode)">Cetak</button>
                                            <button type="button" class="btn-pdf-resep" data-kode="{{ $log['kode_permintaan'] }}" onclick="downloadResepPdf(this.dataset.kode)">PDF</button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr id="history-empty-row">
                                <td colspan="{{ $unit === 'apotek' ? 9 : 8 }}" style="text-align: center; color: var(--text-muted); padding: 24px;">
                                    Tidak ada permintaan tercatat pada tanggal {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Hidden audio element as fallback -->
    <audio id="alarm-audio" src="{{ asset('sounds/alarm.mp3') }}" preload="auto"></audio>

    @if($unit === 'apotek')
        <iframe id="resep-print-frame" title="Frame Cetak Resep" style="position:fixed;width:0;height:0;border:0;right:0;bottom:0;" aria-hidden="true"></iframe>
        <script src="{{ asset('js/qz-tray.js') }}"></script>
    @endif

    <script>
        const UNIT = @json($unit);
        const POLL_INTERVAL = {{ $pollInterval }};
        const POLL_URL = @json(url("/api/alarm/{$unit}/poll"));
        const HISTORY_URL = @json(url("/api/alarm/{$unit}/history"));
        const ACK_BASE_URL = @json(url('/api/alarm'));
        const PRINT_RESEP_BASE_URL = @json(url('/apotek/resep'));
        const TODAY_DATE = @json($todayDate);
        let selectedHistoryDate = @json($selectedDate);
        let currentHistoryList = @json($todayLogs->values());
        let historyFetchSeq = 0;
        const QZ_ENABLED = @json($unit === 'apotek' && ! empty($apotekPrint['qz_enabled']));
        const QZ_PRINT_MODE = @json((string) ($apotekPrint['qz_mode'] ?? 'raw'));
        const QZ_PRINTER_NAME = @json((string) ($apotekPrint['printer_name'] ?? 'XH-80UL'));
        const QZ_PAPER_WIDTH_MM = {{ (int) ($apotekPrint['paper_width_mm'] ?? 80) }};
        const QZ_CERT_URL = @json(url('/api/qz/certificate'));
        const QZ_SIGN_URL = @json(url('/api/qz/sign'));

        // State tracking
        let seenAlarmIds = new Set();
        let activeAlarmsMap = new Map();
        let pollingTimer = null;
        let audioContext = null;

        // Title Blink & Sound Alert State
        const DEFAULT_DOCUMENT_TITLE = document.title;
        let titleBlinkInterval = null;
        let titleBlinkState = false;

        // Populate initial server-rendered active alarms
        @foreach($activeAlarms as $alarm)
            seenAlarmIds.add("{{ $alarm->id }}:{{ (int) ($alarm->revisi_count ?? 0) }}");
            activeAlarmsMap.set({{ $alarm->id }}, {
                id: {{ $alarm->id }},
                kode_permintaan: @json($alarm->kode_permintaan),
                no_rawat: @json($alarm->no_rawat),
                nama_pasien: @json($alarm->nama_pasien ?? '-'),
                nama_dokter: @json($alarm->nama_dokter ?? '-'),
                jenis_rawat: @json($alarm->jenis_rawat ?? '-'),
                is_racikan: @json((bool) ($alarm->is_racikan ?? false)),
                revisi_count: {{ (int) ($alarm->revisi_count ?? 0) }},
                waktu_terdeteksi: @json($alarm->waktu_terdeteksi?->toIso8601String()),
                jam: @json($alarm->waktu_terdeteksi?->format('H:i:s')),
                keterangan: ''
            });
        @endforeach

        // Digital Clock
        function updateClock() {
            const now = new Date();
            document.getElementById('clock-display').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Desktop Notification Support Helpers
        function updateNotifButtonState() {
            const btn = document.getElementById('btn-toggle-notif');
            const banner = document.getElementById('notif-banner');
            const bannerText = document.getElementById('notif-banner-text');
            if (!btn) return;

            if (!('Notification' in window)) {
                btn.disabled = true;
                btn.className = 'btn btn-outline';
                btn.textContent = '⚠️ Notifikasi Tidak Didukung';
                if (banner && bannerText) {
                    bannerText.textContent = 'Browser ini tidak mendukung Web Notifications API.';
                    banner.style.display = 'flex';
                }
                return;
            }

            if (Notification.permission === 'granted') {
                btn.disabled = false;
                btn.className = 'btn btn-outline';
                btn.style.color = 'var(--primary-dark)';
                btn.style.borderColor = 'var(--primary)';
                btn.style.backgroundColor = 'var(--primary-soft)';
                btn.innerHTML = '🔔 Notifikasi Desktop: Aktif';
                if (banner) banner.style.display = 'none';
            } else if (Notification.permission === 'denied') {
                btn.disabled = false;
                btn.className = 'btn btn-outline';
                btn.style.color = 'var(--danger)';
                btn.style.borderColor = 'var(--danger)';
                btn.style.backgroundColor = 'var(--danger-soft)';
                btn.innerHTML = '🔕 Notifikasi Diblokir';
                if (banner && bannerText) {
                    bannerText.innerHTML = 'Notifikasi desktop diblokir di browser. Mohon izinkan notifikasi melalui ikon setelan di sebelah URL.';
                    banner.style.display = 'flex';
                }
            } else {
                btn.disabled = false;
                btn.className = 'btn btn-primary';
                btn.style.color = '';
                btn.style.borderColor = '';
                btn.style.backgroundColor = '';
                btn.innerHTML = '🔔 Aktifkan Notifikasi Desktop';
                if (banner && bannerText) {
                    bannerText.textContent = 'Aktifkan notifikasi desktop agar permintaan baru tetap muncul saat Anda membuka Khanza.';
                    banner.style.display = 'flex';
                }
            }
        }

        async function requestNotificationPermission() {
            if (!('Notification' in window)) {
                alert('Browser ini tidak mendukung Web Notifications API.');
                return;
            }

            if (Notification.permission === 'denied') {
                alert('Izin notifikasi diblokir di browser. Silakan klik ikon di sebelah kiri URL browser untuk mengizinkan notifikasi.');
                return;
            }

            try {
                if (!audioContext) {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    audioContext = new AudioCtx();
                }
                if (audioContext.state === 'suspended') {
                    await audioContext.resume();
                }

                const permission = await Notification.requestPermission();
                updateNotifButtonState();

                if (permission === 'granted') {
                    const testNotif = new Notification('Portal Alarm RS Nirwana', {
                        body: `Notifikasi desktop untuk Unit ${UNIT.toUpperCase()} telah berhasil diaktifkan.`,
                        icon: '{{ asset("favicon.ico") }}'
                    });
                    testNotif.onclick = () => {
                        window.focus();
                        testNotif.close();
                    };
                }
            } catch (err) {
                console.error('Gagal meminta izin notifikasi:', err);
            }
        }

        // Title Blinking Helpers
        function startTitleBlink() {
            if (titleBlinkInterval) return;
            titleBlinkInterval = setInterval(() => {
                const count = activeAlarmsMap.size;
                if (count > 0 && document.hidden) {
                    titleBlinkState = !titleBlinkState;
                    document.title = titleBlinkState
                        ? `🚨 (${count}) PERMINTAAN MASUK!`
                        : DEFAULT_DOCUMENT_TITLE;
                } else if (!document.hidden) {
                    stopTitleBlink();
                }
            }, 800);
        }

        function stopTitleBlink() {
            if (titleBlinkInterval) {
                clearInterval(titleBlinkInterval);
                titleBlinkInterval = null;
            }
            document.title = DEFAULT_DOCUMENT_TITLE;
        }

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                stopTitleBlink();
            } else if (activeAlarmsMap.size > 0) {
                startTitleBlink();
            }
        });

        // Play Alarm Audio
        function playChimeSound() {
            const audio = document.getElementById('alarm-audio');
            if (audio) {
                audio.currentTime = 0;
                audio.play().catch((err) => {
                    console.warn('Audio tag play gagal, coba synth fallback:', err);
                    playSynthChime();
                });
            } else {
                playSynthChime();
            }
        }

        // Repeating Alarm Sound Loop (setiap 5 detik)
        let alarmSoundLoopTimer = null;
        const ALARM_SOUND_INTERVAL = 5000;

        function startAlarmSoundLoop() {
            if (alarmSoundLoopTimer) return;
            playChimeSound();
            alarmSoundLoopTimer = setInterval(() => {
                if (activeAlarmsMap.size > 0) {
                    playChimeSound();
                } else {
                    stopAlarmSoundLoop();
                }
            }, ALARM_SOUND_INTERVAL);
        }

        function stopAlarmSoundLoop() {
            if (alarmSoundLoopTimer) {
                clearInterval(alarmSoundLoopTimer);
                alarmSoundLoopTimer = null;
            }
            const audio = document.getElementById('alarm-audio');
            if (audio) {
                audio.pause();
                audio.currentTime = 0;
            }
        }

        // Web Audio API Chime Synth Fallback
        function playSynthChime() {
            try {
                if (!audioContext) {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    audioContext = new AudioCtx();
                }

                if (audioContext.state === 'suspended') {
                    audioContext.resume();
                }

                const now = audioContext.currentTime;

                const osc1 = audioContext.createOscillator();
                const gain1 = audioContext.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(587.33, now);
                gain1.gain.setValueAtTime(0.35, now);
                gain1.gain.exponentialRampToValueAtTime(0.0001, now + 0.35);
                osc1.connect(gain1);
                gain1.connect(audioContext.destination);
                osc1.start(now);
                osc1.stop(now + 0.35);

                const osc2 = audioContext.createOscillator();
                const gain2 = audioContext.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(880.0, now + 0.22);
                gain2.gain.setValueAtTime(0.35, now + 0.22);
                gain2.gain.exponentialRampToValueAtTime(0.0001, now + 0.75);
                osc2.connect(gain2);
                gain2.connect(audioContext.destination);
                osc2.start(now + 0.22);
                osc2.stop(now + 0.75);
            } catch (e) {
                console.error('Synth fallback gagal:', e);
            }
        }

        // Test Sound Button
        document.getElementById('btn-test-sound').addEventListener('click', () => {
            playChimeSound();
        });

        // Desktop Notification Trigger Helper
        function triggerDesktopNotification(item) {
            if (!('Notification' in window) || Notification.permission !== 'granted') {
                return;
            }

            try {
                const isRevisi = Number(item.revisi_count || 0) > 0;
                const isRacikan = Boolean(item.is_racikan);
                const notifTitle = isRevisi
                    ? `🚨 Tambahan Resep${isRacikan ? ' (Racikan)' : ''} [${item.kode_permintaan}]`
                    : (isRacikan
                        ? `🚨 Resep Racikan Baru [${item.kode_permintaan}]`
                        : `🚨 Permintaan Baru [${item.kode_permintaan}]`);

                const notif = new Notification(notifTitle, {
                    body: `Pasien: ${item.nama_pasien || '-'} (${item.jenis_rawat || '-'})\nDokter: ${item.nama_dokter || '-'}\nNo. Rawat: ${item.no_rawat}`,
                    icon: '{{ asset("favicon.ico") }}',
                    tag: `alarm-${item.id}-rev-${Number(item.revisi_count || 0)}`,
                    requireInteraction: true
                });

                notif.onclick = function() {
                    window.focus();
                    this.close();
                };
            } catch (err) {
                console.error('Gagal memicu desktop notification:', err);
            }
        }

        // Bind Notification Button
        document.getElementById('btn-toggle-notif').addEventListener('click', requestNotificationPermission);
        updateNotifButtonState();

        function renderJenisRawatBadge(jenisRawat) {
            const label = jenisRawat || '-';
            const cls = label === 'Ralan'
                ? 'badge-rawat-ralan'
                : (label === 'Ranap' ? 'badge-rawat-ranap' : 'badge-rawat-default');
            return `<span class="badge-jenis-rawat ${cls}">${escapeHtml(label)}</span>`;
        }

        function renderApotekExtraBadges(item) {
            let html = '';
            if (item && item.is_racikan) {
                html += '<span class="badge-racikan">Racikan</span>';
            }
            if (item && Number(item.revisi_count || 0) > 0) {
                html += '<span class="badge-revisi">Tambahan Resep</span>';
            }
            return html;
        }

        // Render Main Page Active Alarms List
        function renderMainActiveList() {
            const container = document.getElementById('alarm-list-container');
            const counter = document.getElementById('active-counter');
            const activeList = Array.from(activeAlarmsMap.values());

            counter.textContent = activeList.length;
            if (activeList.length > 0) {
                counter.classList.remove('zero');
            } else {
                counter.classList.add('zero');
            }

            if (activeList.length === 0) {
                container.innerHTML = `
                    <div id="empty-state-card" class="empty-state">
                        <div class="icon">✨</div>
                        <h4>Tidak ada permintaan baru</h4>
                        <p>Sistem siap. Halaman akan berbunyi dan menampilkan kartu merah saat order masuk.</p>
                    </div>
                `;
                return;
            }

            let html = '';
            activeList.forEach((alarm) => {
                html += `
                    <div class="alarm-card" id="alarm-card-${alarm.id}" data-alarm-id="${alarm.id}" data-kode-permintaan="${escapeHtml(alarm.kode_permintaan)}">
                        <div class="alarm-card-body">
                            <div class="alarm-card-header">
                                <span class="alarm-code">${escapeHtml(alarm.kode_permintaan)}</span>
                                <span class="alarm-badge-rawat">No. Rawat: ${escapeHtml(alarm.no_rawat)}</span>
                                ${renderJenisRawatBadge(alarm.jenis_rawat)}
                                ${renderApotekExtraBadges(alarm)}
                            </div>
                            <div class="alarm-patient">${escapeHtml(alarm.nama_pasien || '-')}</div>
                            <div class="alarm-doctor">Dokter: ${escapeHtml(alarm.nama_dokter || '-')}</div>
                            <div class="alarm-time">
                                🕒 Masuk: ${escapeHtml(alarm.jam || 'Hari ini')}
                            </div>
                            ${alarm.keterangan ? `<div class="alarm-desc">${escapeHtml(alarm.keterangan)}</div>` : ''}
                        </div>
                        <div class="action-btn-group">
                            ${UNIT === 'apotek' ? `<button type="button" class="btn-pdf-resep" data-kode="${escapeHtml(alarm.kode_permintaan)}" onclick="downloadResepPdf(this.dataset.kode)">Simpan PDF</button>` : ''}
                            <button type="button" class="btn btn-ack" onclick="acknowledgeAlarm(${alarm.id})">
                                ✓ Tandai Selesai
                            </button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        function formatDisplayDate(isoDate) {
            if (!isoDate || typeof isoDate !== 'string') return '-';
            const parts = isoDate.split('-');
            if (parts.length !== 3) return isoDate;
            return `${parts[2]}/${parts[1]}/${parts[0]}`;
        }

        function renderHistoryStatusBadge(log) {
            const st = log.status || (log.is_ack ? 'selesai' : 'menunggu');
            if (st === 'selesai') {
                return '<span class="badge-ack-done">✓ Selesai</span>';
            }
            if (st === 'menunggu') {
                return '<span style="font-size: 0.75rem; font-weight: 600; color: var(--danger); background: var(--danger-soft); padding: 2px 8px; border-radius: 4px;">Menunggu</span>';
            }
            return '<span class="badge-status-arsip">Arsip</span>';
        }

        function updateHistoryHeaderMeta(filteredCount, totalCount) {
            const heading = document.getElementById('history-section-heading');
            const countLabel = document.getElementById('history-count-label');
            const btnToday = document.getElementById('btn-history-today');

            if (heading) {
                heading.textContent = selectedHistoryDate === TODAY_DATE
                    ? 'Riwayat Permintaan Hari Ini'
                    : `Riwayat Permintaan Tanggal ${formatDisplayDate(selectedHistoryDate)}`;
            }

            if (btnToday) {
                btnToday.style.display = selectedHistoryDate === TODAY_DATE ? 'none' : 'inline-flex';
            }

            if (countLabel) {
                if (filteredCount !== totalCount) {
                    countLabel.textContent = `Menampilkan ${filteredCount} dari ${totalCount} data`;
                } else {
                    countLabel.textContent = `Menampilkan ${totalCount} data (maksimal 300 per tanggal)`;
                }
            }
        }

        // Render Riwayat Permintaan berdasarkan tanggal & filter pencarian
        function renderHistory(historyList) {
            const tbody = document.getElementById('history-tbody');
            if (!tbody || !Array.isArray(historyList)) return;

            const searchInput = document.getElementById('history-search-input');
            const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';

            const filtered = keyword === ''
                ? historyList
                : historyList.filter((item) => {
                    const haystack = [
                        item.kode_permintaan,
                        item.no_rawat,
                        item.nama_pasien,
                        item.nama_dokter,
                        item.jenis_rawat,
                        item.is_racikan ? 'racikan' : '',
                        Number(item.revisi_count || 0) > 0 ? 'tambahan revisi' : ''
                    ].join(' ').toLowerCase();
                    return haystack.includes(keyword);
                });

            updateHistoryHeaderMeta(filtered.length, historyList.length);
            const colSpan = UNIT === 'apotek' ? 9 : 8;

            if (filtered.length === 0) {
                const emptyMsg = historyList.length === 0
                    ? `Tidak ada permintaan tercatat pada tanggal ${formatDisplayDate(selectedHistoryDate)}.`
                    : `Tidak ada hasil yang cocok dengan pencarian "${escapeHtml(searchInput.value.trim())}" pada tanggal ${formatDisplayDate(selectedHistoryDate)}.`;

                tbody.innerHTML = `
                    <tr id="history-empty-row">
                        <td colspan="${colSpan}" style="text-align: center; color: var(--text-muted); padding: 24px;">${emptyMsg}</td>
                    </tr>
                `;
                return;
            }

            let html = '';
            filtered.forEach((log, index) => {
                const statusBadge = renderHistoryStatusBadge(log);
                const rowDomId = log.id ? `history-row-${log.id}` : `history-row-kode-${index}`;

                const actionCell = UNIT === 'apotek'
                    ? `<td><div class="action-btn-group"><button type="button" class="btn-print-resep" data-kode="${escapeHtml(log.kode_permintaan)}" onclick="printResep(this.dataset.kode)">Cetak</button><button type="button" class="btn-pdf-resep" data-kode="${escapeHtml(log.kode_permintaan)}" onclick="downloadResepPdf(this.dataset.kode)">PDF</button></div></td>`
                    : '';

                html += `
                    <tr id="${rowDomId}">
                        <td>${index + 1}</td>
                        <td style="font-family: monospace; font-weight: 600;">${escapeHtml(log.kode_permintaan)}</td>
                        <td style="font-weight: 600;">${escapeHtml(log.nama_pasien || '-')}</td>
                        <td>${escapeHtml(log.nama_dokter || '-')}</td>
                        <td><div class="badge-cell-group">${renderJenisRawatBadge(log.jenis_rawat)}${renderApotekExtraBadges(log)}</div></td>
                        <td>${escapeHtml(log.waktu_masuk)}</td>
                        <td>${escapeHtml(log.waktu_selesai)}</td>
                        <td>${statusBadge}</td>
                        ${actionCell}
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        async function loadHistoryForDate(targetDate) {
            if (!targetDate) return;
            const tbody = document.getElementById('history-tbody');
            const dateInput = document.getElementById('history-date-input');
            const colSpan = UNIT === 'apotek' ? 9 : 8;

            selectedHistoryDate = targetDate;
            if (dateInput && dateInput.value !== targetDate) {
                dateInput.value = targetDate;
            }

            // Sinkronkan query ?date= di URL browser tanpa reload halaman
            try {
                const nextUrl = new URL(window.location.href);
                if (targetDate === TODAY_DATE) {
                    nextUrl.searchParams.delete('date');
                } else {
                    nextUrl.searchParams.set('date', targetDate);
                }
                window.history.replaceState({}, '', nextUrl.toString());
            } catch (e) {
                // Abaikan jika browser tidak mendukung URL API
            }

            const seq = ++historyFetchSeq;
            if (tbody) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="${colSpan}" style="text-align: center; color: var(--text-muted); padding: 24px;">
                            Memuat data tanggal ${formatDisplayDate(targetDate)}...
                        </td>
                    </tr>
                `;
            }

            try {
                const res = await fetch(`${HISTORY_URL}?date=${encodeURIComponent(targetDate)}`, {
                    headers: { 'Accept': 'application/json' }
                });

                if (seq !== historyFetchSeq) return;

                if (!res.ok) {
                    throw new Error('HTTP ' + res.status);
                }

                const data = await res.json();
                currentHistoryList = Array.isArray(data.history) ? data.history : [];
                renderHistory(currentHistoryList);
            } catch (err) {
                if (seq !== historyFetchSeq) return;
                console.error('Gagal memuat riwayat tanggal:', err);
                if (tbody) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="${colSpan}" style="text-align: center; color: var(--danger); padding: 24px;">
                                Gagal memuat data tanggal ${formatDisplayDate(targetDate)}.
                                <button type="button" class="btn-history-retry" style="margin-left: 8px;" onclick="loadHistoryForDate('${escapeHtml(targetDate)}')">Muat Ulang</button>
                            </td>
                        </tr>
                    `;
                }
            }
        }

        // Event listener filter tanggal & pencarian riwayat
        document.getElementById('history-date-input').addEventListener('change', (e) => {
            const picked = e.target.value || TODAY_DATE;
            loadHistoryForDate(picked);
        });

        document.getElementById('btn-history-today').addEventListener('click', () => {
            loadHistoryForDate(TODAY_DATE);
        });

        document.getElementById('history-search-input').addEventListener('input', () => {
            renderHistory(currentHistoryList);
        });

        // Polling loop
        async function fetchPoll() {
            try {
                const res = await fetch(POLL_URL, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!res.ok) {
                    console.warn('Poll response not ok:', res.status);
                    return;
                }

                const data = await res.json();
                const activeFromApi = data.active || [];
                let hasNewOrder = false;

                // Sync active map
                const currentApiIds = new Set();

                activeFromApi.forEach((item) => {
                    currentApiIds.add(item.id);

                    // Cek ID + revisi_count agar tambahan resep sesudah ack memicu alarm & toast ulang
                    const seenKey = `${item.id}:${Number(item.revisi_count || 0)}`;
                    if (!seenAlarmIds.has(seenKey)) {
                        seenAlarmIds.add(seenKey);
                        hasNewOrder = true;
                        triggerDesktopNotification(item);
                    }

                    activeAlarmsMap.set(item.id, item);
                });

                // Remove alarms that were acknowledged elsewhere
                for (const existingId of activeAlarmsMap.keys()) {
                    if (!currentApiIds.has(existingId)) {
                        activeAlarmsMap.delete(existingId);
                    }
                }

                // If new order detected or active alarms present without loop, trigger alarm loop
                if (hasNewOrder || (activeAlarmsMap.size > 0 && !alarmSoundLoopTimer)) {
                    startAlarmSoundLoop();
                    if (document.hidden) {
                        startTitleBlink();
                    }
                }

                // If no active alarms left, stop sound loop and title blink
                if (activeAlarmsMap.size === 0) {
                    stopAlarmSoundLoop();
                    stopTitleBlink();
                }

                // Update UI in main window
                renderMainActiveList();

                // Auto-refresh riwayat hanya jika sedang melihat tanggal hari ini
                if (data.history && selectedHistoryDate === TODAY_DATE) {
                    currentHistoryList = data.history;
                    renderHistory(currentHistoryList);
                }

                document.getElementById('last-poll-time').textContent =
                    'Diperbarui: ' + new Date().toLocaleTimeString('id-ID', { hour12: false });

            } catch (err) {
                console.error('Error saat polling alarm:', err);
            }
        }

        // Status badge printer QZ Tray (khusus unit apotek)
        function setPrinterStatus(connected, label) {
            const pill = document.getElementById('printer-status-pill');
            if (!pill) return;
            pill.textContent = label;
            pill.classList.toggle('connected', Boolean(connected));
        }

        // Inisialisasi QZ Tray dengan auto-sign sertifikat RSA dari backend
        let qzSecurityConfigured = false;
        let cachedQzPrinter = null;

        async function resolveQzPrinter() {
            if (cachedQzPrinter) return cachedQzPrinter;
            cachedQzPrinter = await qz.printers.find(QZ_PRINTER_NAME);
            return cachedQzPrinter;
        }

        function configureQzSecurity() {
            if (qzSecurityConfigured || typeof qz === 'undefined') return;
            qzSecurityConfigured = true;

            qz.security.setCertificatePromise(function (resolve, reject) {
                fetch(QZ_CERT_URL, { cache: 'no-store' })
                    .then((res) => res.ok ? res.text() : Promise.reject(new Error('HTTP ' + res.status)))
                    .then(resolve)
                    .catch(reject);
            });

            qz.security.setSignatureAlgorithm('SHA512');
            qz.security.setSignaturePromise(function (toSign) {
                return function (resolve, reject) {
                    fetch(QZ_SIGN_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'text/plain'
                        },
                        body: JSON.stringify({ request: toSign })
                    })
                        .then((res) => res.ok ? res.text() : Promise.reject(new Error('HTTP ' + res.status)))
                        .then(resolve)
                        .catch(reject);
                };
            });
        }

        async function initQzTray() {
            if (UNIT !== 'apotek') return;
            if (!QZ_ENABLED || typeof qz === 'undefined') {
                setPrinterStatus(false, 'Printer: Mode Browser');
                return;
            }

            configureQzSecurity();

            try {
                if (!qz.websocket.isActive()) {
                    await qz.websocket.connect({ retries: 2, delay: 1 });
                }
                await resolveQzPrinter();
                setPrinterStatus(true, `Printer: ${QZ_PRINTER_NAME} (Silent)`);

                qz.websocket.setClosedCallbacks(() => {
                    cachedQzPrinter = null;
                    setPrinterStatus(false, 'Printer: Mode Browser');
                });
            } catch (err) {
                cachedQzPrinter = null;
                console.warn('QZ Tray tidak terhubung, fallback ke mode browser:', err);
                setPrinterStatus(false, 'Printer: Mode Browser');
            }
        }

        // Unduh file PDF resep (khusus unit apotek)
        function downloadResepPdf(kodePermintaan) {
            if (UNIT !== 'apotek' || !kodePermintaan) return;
            const encoded = encodeURIComponent(String(kodePermintaan).trim());
            if (!encoded) return;
            window.location.href = `${PRINT_RESEP_BASE_URL}/${encoded}/pdf`;
        }

        // Fallback cetak struk resep thermal 80mm via hidden iframe (modal browser)
        function printResepViaIframe(kodePermintaan) {
            const frame = document.getElementById('resep-print-frame');
            if (!frame) return;

            const encoded = encodeURIComponent(String(kodePermintaan).trim());
            frame.src = `${PRINT_RESEP_BASE_URL}/${encoded}/print?t=${Date.now()}`;
        }

        // Helper load image dari Data URI untuk Canvas thermal
        function loadCanvasImage(src) {
            return new Promise((resolve) => {
                if (!src) {
                    resolve(null);
                    return;
                }
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => resolve(null);
                img.src = src;
            });
        }

        // Pecah teks panjang sesuai lebar kolom Canvas
        function wrapCanvasText(ctx, text, maxWidth) {
            const words = String(text || '').trim().split(/\s+/).filter(Boolean);
            if (words.length === 0) return ['-'];

            const lines = [];
            let current = words[0];

            for (let i = 1; i < words.length; i++) {
                const candidate = current + ' ' + words[i];
                if (ctx.measureText(candidate).width <= maxWidth) {
                    current = candidate;
                } else {
                    lines.push(current);
                    current = words[i];
                }
            }
            lines.push(current);
            return lines;
        }

        // Render struk resep ke Canvas 203 DPI di Chrome (dipakai mode raw-raster & image)
        async function renderResepCanvas(data, paperWidthMm, exactDotWidth = null) {
            const dpi = 203;
            const pxPerMm = dpi / 25.4; // ~7.992 px/mm
            const widthPx = exactDotWidth ? exactDotWidth : Math.round(paperWidthMm * pxPerMm);
            const padX = exactDotWidth ? 8 : Math.round(4 * pxPerMm);
            const contentWidth = widthPx - padX * 2;
            const rightEdge = widthPx - padX;

            const canvas = document.createElement('canvas');
            canvas.width = widthPx;
            canvas.height = 2400; // sementara untuk ukur tinggi aktual
            const ctx = canvas.getContext('2d');

            const [logoImg, qrImg] = await Promise.all([
                loadCanvasImage(data.kop && data.kop.logo_data_uri),
                loadCanvasImage(data.tte_qr_data_uri),
            ]);
            const fontFamily = 'Tahoma, Arial, Helvetica, sans-serif';

            // Pre-layout helper: ukur dulu lalu gambar ulang di canvas ukuran pas
            function drawReceipt(targetCtx) {
                targetCtx.fillStyle = '#ffffff';
                targetCtx.fillRect(0, 0, widthPx, targetCtx.canvas.height);
                targetCtx.fillStyle = '#000000';
                targetCtx.strokeStyle = '#000000';
                targetCtx.textBaseline = 'top';

                let y = Math.round(3 * pxPerMm);

                // 1. Kop RS (Logo kiri + teks rata tengah di kanan logo)
                const logoBoxW = logoImg ? Math.round(13 * pxPerMm) : 0;
                const logoGap = logoImg ? Math.round(2 * pxPerMm) : 0;
                const kopTextX = padX + logoBoxW + logoGap;
                const kopTextW = contentWidth - logoBoxW - logoGap;
                const kopCenterX = kopTextX + kopTextW / 2;

                let kopTextY = y;
                targetCtx.textAlign = 'center';
                targetCtx.font = `700 23px ${fontFamily}`;
                const titleLines = wrapCanvasText(targetCtx, (data.kop && data.kop.nama_instansi) || 'RUMAH SAKIT UMUM NIRWANA', kopTextW);
                titleLines.forEach((line) => {
                    targetCtx.fillText(line, kopCenterX, kopTextY);
                    kopTextY += 27;
                });

                targetCtx.font = `400 18px ${fontFamily}`;
                const subLines = [];
                if (data.kop && data.kop.alamat_lengkap) {
                    wrapCanvasText(targetCtx, data.kop.alamat_lengkap, kopTextW).forEach((l) => subLines.push(l));
                }
                if (data.kop && data.kop.kontak) {
                    wrapCanvasText(targetCtx, data.kop.kontak, kopTextW).forEach((l) => subLines.push(l));
                }
                if (data.kop && data.kop.email) {
                    wrapCanvasText(targetCtx, 'E-mail : ' + data.kop.email, kopTextW).forEach((l) => subLines.push(l));
                }
                subLines.forEach((line) => {
                    targetCtx.fillText(line, kopCenterX, kopTextY);
                    kopTextY += 22;
                });

                const kopTextHeight = kopTextY - y;
                let logoHeightDrawn = 0;
                if (logoImg && logoImg.width > 0 && logoImg.height > 0) {
                    const maxLogoPx = Math.round(12 * pxPerMm);
                    const scale = Math.min(maxLogoPx / logoImg.width, maxLogoPx / logoImg.height);
                    const drawW = Math.round(logoImg.width * scale);
                    const drawH = Math.round(logoImg.height * scale);
                    const logoY = y + Math.max(0, Math.round((kopTextHeight - drawH) / 2));
                    targetCtx.drawImage(logoImg, padX, logoY, drawW, drawH);
                    logoHeightDrawn = drawH;
                }

                y = Math.max(kopTextY, y + logoHeightDrawn) + Math.round(2 * pxPerMm);

                // Garis ganda kop
                targetCtx.lineWidth = 2;
                targetCtx.beginPath();
                targetCtx.moveTo(padX, y);
                targetCtx.lineTo(rightEdge, y);
                targetCtx.stroke();
                y += 4;
                targetCtx.beginPath();
                targetCtx.moveTo(padX, y);
                targetCtx.lineTo(rightEdge, y);
                targetCtx.stroke();
                y += Math.round(2.5 * pxPerMm);

                // 2. Identitas Pasien (tanpa No. Rawat & No. Resep)
                const labelW = Math.round(25 * pxPerMm);
                const colonX = padX + labelW;
                const valX = colonX + Math.round(3 * pxPerMm);
                const valMaxW = rightEdge - valX;

                const metaRows = [
                    ['Nama Pasien', data.resep.nm_pasien],
                    ['No. R.M.', data.resep.no_rkm_medis],
                    ['Penanggung', data.resep.penanggung],
                    ['Pemberi Resep', data.resep.pemberi_resep],
                ];

                targetCtx.textAlign = 'left';
                metaRows.forEach(([label, val]) => {
                    targetCtx.font = `400 20px ${fontFamily}`;
                    targetCtx.fillText(label, padX, y);
                    targetCtx.fillText(':', colonX, y);

                    targetCtx.font = `600 20px ${fontFamily}`;
                    const wrapped = wrapCanvasText(targetCtx, val, valMaxW);
                    wrapped.forEach((line) => {
                        targetCtx.fillText(line, valX, y);
                        y += 25;
                    });
                    y += 2;
                });

                y += Math.round(1.5 * pxPerMm);
                targetCtx.lineWidth = 2;
                targetCtx.beginPath();
                targetCtx.moveTo(padX, y);
                targetCtx.lineTo(rightEdge, y);
                targetCtx.stroke();
                y += Math.round(2 * pxPerMm);

                // 3. Daftar Item Obat Non-Racikan & Kelompok Racikan (tanpa harga)
                const items = Array.isArray(data.items) ? data.items : [];
                const racikan = Array.isArray(data.racikan) ? data.racikan : [];
                if (items.length === 0 && racikan.length === 0) {
                    targetCtx.font = `400 19px ${fontFamily}`;
                    targetCtx.textAlign = 'center';
                    targetCtx.fillText('(Belum ada item obat tercatat. Cek di Khanza.)', padX + contentWidth / 2, y);
                    y += 30;
                } else {
                    const noColW = Math.round(7.5 * pxPerMm);
                    const qtyColReserve = Math.round(21 * pxPerMm);
                    const nameX = padX + noColW;
                    const nameMaxW = contentWidth - noColW - qtyColReserve;
                    const aturanMaxW = contentWidth - noColW;

                    items.forEach((item) => {
                        const qtyText = item.kode_sat ? `${item.jml_formatted} ${item.kode_sat}` : `${item.jml_formatted}`;

                        targetCtx.font = `700 20px ${fontFamily}`;
                        targetCtx.textAlign = 'left';
                        targetCtx.fillText('R/', padX, y);

                        targetCtx.font = `600 20px ${fontFamily}`;
                        targetCtx.textAlign = 'right';
                        targetCtx.fillText(qtyText, rightEdge, y);

                        targetCtx.font = `400 20px ${fontFamily}`;
                        targetCtx.textAlign = 'left';
                        const nameLines = wrapCanvasText(targetCtx, item.nama_brng, nameMaxW);
                        nameLines.forEach((line) => {
                            targetCtx.fillText(line, nameX, y);
                            y += 25;
                        });

                        if (item.aturan_pakai) {
                            targetCtx.font = `400 18px ${fontFamily}`;
                            const aturanLines = wrapCanvasText(targetCtx, item.aturan_pakai, aturanMaxW);
                            aturanLines.forEach((line) => {
                                targetCtx.fillText(line, nameX, y);
                                y += 22;
                            });
                        }

                        y += 6;
                    });

                    racikan.forEach((grup) => {
                        const headerQty = [grup.jml_dr_formatted, grup.satuan_racik].filter(Boolean).join(' ');

                        targetCtx.font = `700 20px ${fontFamily}`;
                        targetCtx.textAlign = 'left';
                        targetCtx.fillText('R/', padX, y);

                        if (headerQty) {
                            targetCtx.textAlign = 'right';
                            targetCtx.fillText(headerQty, rightEdge, y);
                        }

                        targetCtx.textAlign = 'left';
                        const judulLines = wrapCanvasText(targetCtx, grup.judul || 'Racikan', nameMaxW);
                        judulLines.forEach((line) => {
                            targetCtx.fillText(line, nameX, y);
                            y += 25;
                        });

                        const details = Array.isArray(grup.detail) ? grup.detail : [];
                        details.forEach((bahan) => {
                            const bahanLabel = bahan.takaran
                                ? `- ${bahan.nama_brng} (${bahan.takaran})`
                                : `- ${bahan.nama_brng}`;
                            const bahanQty = bahan.kode_sat
                                ? `${bahan.jml_formatted} ${bahan.kode_sat}`
                                : `${bahan.jml_formatted}`;

                            targetCtx.font = `600 18px ${fontFamily}`;
                            targetCtx.textAlign = 'right';
                            targetCtx.fillText(bahanQty, rightEdge, y);

                            targetCtx.font = `400 18px ${fontFamily}`;
                            targetCtx.textAlign = 'left';
                            const bahanLines = wrapCanvasText(targetCtx, bahanLabel, nameMaxW);
                            bahanLines.forEach((line) => {
                                targetCtx.fillText(line, nameX, y);
                                y += 22;
                            });
                        });

                        if (grup.aturan_pakai) {
                            targetCtx.font = `400 18px ${fontFamily}`;
                            targetCtx.textAlign = 'left';
                            wrapCanvasText(targetCtx, grup.aturan_pakai, aturanMaxW).forEach((line) => {
                                targetCtx.fillText(line, nameX, y);
                                y += 22;
                            });
                        }

                        if (grup.keterangan) {
                            targetCtx.font = `400 18px ${fontFamily}`;
                            targetCtx.textAlign = 'left';
                            wrapCanvasText(targetCtx, `Ket: ${grup.keterangan}`, aturanMaxW).forEach((line) => {
                                targetCtx.fillText(line, nameX, y);
                                y += 22;
                            });
                        }

                        y += 8;
                    });
                }

                // 4. Tanggal & Slot TTD Dokter (Persiapan TTE)
                y += Math.round(3.5 * pxPerMm);
                const sigWidth = Math.round(45 * pxPerMm);
                const sigCenterX = rightEdge - sigWidth / 2;
                const kabupaten = (data.kop && data.kop.kabupaten) ? data.kop.kabupaten : 'Banjarbaru';

                targetCtx.textAlign = 'center';
                targetCtx.font = `400 19px ${fontFamily}`;
                targetCtx.fillText(`${kabupaten}, ${data.tanggal_resep}`, sigCenterX, y);
                y += 24;

                // Gambar QR TTE 24mm tajam (tanpa smoothing) atau ruang kosong 20mm bila nonaktif
                if (qrImg && qrImg.width > 0 && qrImg.height > 0) {
                    const qrSizePx = Math.round(24 * pxPerMm);
                    const qrX = Math.round(sigCenterX - qrSizePx / 2);
                    y += Math.round(1.5 * pxPerMm);
                    const prevSmoothing = targetCtx.imageSmoothingEnabled;
                    targetCtx.imageSmoothingEnabled = false;
                    targetCtx.drawImage(qrImg, qrX, y, qrSizePx, qrSizePx);
                    targetCtx.imageSmoothingEnabled = prevSmoothing;
                    y += qrSizePx + Math.round(1.5 * pxPerMm);
                } else {
                    y += Math.round(20 * pxPerMm);
                }

                targetCtx.font = `700 20px ${fontFamily}`;
                const docLines = wrapCanvasText(targetCtx, data.resep.pemberi_resep, sigWidth);
                docLines.forEach((line) => {
                    targetCtx.fillText(line, sigCenterX, y);
                    y += 25;
                });

                y += Math.round(5 * pxPerMm);
                return y;
            }

            const totalHeightPx = drawReceipt(ctx);
            const finalCanvas = document.createElement('canvas');
            finalCanvas.width = widthPx;
            finalCanvas.height = totalHeightPx;
            const finalCtx = finalCanvas.getContext('2d');
            drawReceipt(finalCtx);

            return {
                canvas: finalCanvas,
                widthPx: widthPx,
                heightPx: totalHeightPx,
                heightMm: Math.ceil(totalHeightPx / pxPerMm),
            };
        }

        // Konversi Canvas 1:1 (576px = 72mm @ 203 DPI) menjadi byte raster ESC/POS GS v 0 + auto-cut
        async function buildEscPosRasterFromCanvasBase64(data, paperWidthMm) {
            const printableDots = paperWidthMm >= 72 ? 576 : 384; // 576 dots untuk 80mm (kelipatan 8)
            const rendered = await renderResepCanvas(data, paperWidthMm, printableDots);
            const { canvas, widthPx, heightPx } = rendered;
            const ctx = canvas.getContext('2d');
            const pixels = ctx.getImageData(0, 0, widthPx, heightPx).data;
            const widthBytes = widthPx / 8;

            const out = [];
            const push = (arr) => { for (let i = 0; i < arr.length; i++) out.push(arr[i]); };

            // ESC @ (Init) + ESC a 1 (Center)
            push([0x1B, 0x40, 0x1B, 0x61, 0x01]);

            // Pecah per band tinggi 200px agar aman di buffer printer thermal untuk resep panjang
            const bandHeight = 200;
            for (let yStart = 0; yStart < heightPx; yStart += bandHeight) {
                const sliceH = Math.min(bandHeight, heightPx - yStart);
                push([
                    0x1D, 0x76, 0x30, 0x00,
                    widthBytes & 0xFF, (widthBytes >> 8) & 0xFF,
                    sliceH & 0xFF, (sliceH >> 8) & 0xFF,
                ]);

                for (let y = yStart; y < yStart + sliceH; y++) {
                    const rowOffset = y * widthPx * 4;
                    for (let xb = 0; xb < widthBytes; xb++) {
                        let b = 0;
                        const baseX = xb * 8;
                        for (let bit = 0; bit < 8; bit++) {
                            const idx = rowOffset + (baseX + bit) * 4;
                            const lum = 0.299 * pixels[idx] + 0.587 * pixels[idx + 1] + 0.114 * pixels[idx + 2];
                            if (lum < 185) {
                                b |= (0x80 >> bit);
                            }
                        }
                        out.push(b);
                    }
                }
            }

            // Feed 3 baris + Auto-Cut (GS V 66 0)
            push([0x0A, 0x0A, 0x0A, 0x1D, 0x56, 0x42, 0x00]);
            return bytesToBase64(out);
        }

        // Cache byte logo raster ESC/POS (GS v 0) supaya tidak re-decode tiap cetak
        let cachedEscPosLogoBytes = null;
        let cachedEscPosLogoSrc = null;

        async function getEscPosLogoBytes(logoDataUri) {
            if (!logoDataUri) return [];
            if (cachedEscPosLogoSrc === logoDataUri && cachedEscPosLogoBytes) {
                return cachedEscPosLogoBytes;
            }

            const img = await loadCanvasImage(logoDataUri);
            if (!img || !img.width || !img.height) return [];

            // Ukuran logo proporsional ~96px (12mm di 203 DPI), lebar wajib kelipatan 8
            const maxDim = 96;
            const scale = Math.min(maxDim / img.width, maxDim / img.height);
            const rawW = Math.max(8, Math.round(img.width * scale));
            const width = Math.ceil(rawW / 8) * 8;
            const height = Math.max(8, Math.round(img.height * scale));

            const c = document.createElement('canvas');
            c.width = width;
            c.height = height;
            const cctx = c.getContext('2d');
            cctx.fillStyle = '#ffffff';
            cctx.fillRect(0, 0, width, height);
            const offsetX = Math.floor((width - rawW) / 2);
            cctx.drawImage(img, offsetX, 0, rawW, height);

            const pixels = cctx.getImageData(0, 0, width, height).data;
            const widthBytes = width / 8;
            const bytes = [
                0x1D, 0x76, 0x30, 0x00,
                widthBytes & 0xFF, (widthBytes >> 8) & 0xFF,
                height & 0xFF, (height >> 8) & 0xFF,
            ];

            for (let y = 0; y < height; y++) {
                for (let xb = 0; xb < widthBytes; xb++) {
                    let b = 0;
                    for (let bit = 0; bit < 8; bit++) {
                        const x = xb * 8 + bit;
                        const idx = (y * width + x) * 4;
                        const lum = 0.299 * pixels[idx] + 0.587 * pixels[idx + 1] + 0.114 * pixels[idx + 2];
                        if (lum < 180) {
                            b |= (0x80 >> bit);
                        }
                    }
                    bytes.push(b);
                }
            }

            cachedEscPosLogoSrc = logoDataUri;
            cachedEscPosLogoBytes = bytes;
            return bytes;
        }

        function wrapPlainText(text, maxChars) {
            const words = String(text || '').trim().split(/\s+/).filter(Boolean);
            if (words.length === 0) return ['-'];

            const lines = [];
            let current = '';
            words.forEach((word) => {
                if (current === '') {
                    current = word;
                } else if ((current + ' ' + word).length <= maxChars) {
                    current += ' ' + word;
                } else {
                    lines.push(current);
                    current = word;
                }
            });
            if (current !== '') lines.push(current);
            return lines;
        }

        function asciiBytes(str) {
            const clean = String(str || '')
                .replace(/[\u2013\u2014]/g, '-')
                .replace(/[^\x09\x0A\x0D\x20-\x7E]/g, ' ');
            const out = [];
            for (let i = 0; i < clean.length; i++) {
                out.push(clean.charCodeAt(i) & 0xFF);
            }
            return out;
        }

        function bytesToBase64(bytes) {
            let binary = '';
            const chunkSize = 0x8000;
            for (let i = 0; i < bytes.length; i += chunkSize) {
                binary += String.fromCharCode.apply(null, bytes.slice(i, i + chunkSize));
            }
            return btoa(binary);
        }

        // Konversi gambar Data URI (misal QR TTE) ke byte raster ESC/POS GS v 0
        async function imageDataUriToEscPosRaster(dataUri, targetPx) {
            const img = await loadCanvasImage(dataUri);
            if (!img || !img.width || !img.height) return [];

            const width = Math.ceil(targetPx / 8) * 8;
            const height = width;
            const c = document.createElement('canvas');
            c.width = width;
            c.height = height;
            const cctx = c.getContext('2d');
            cctx.fillStyle = '#ffffff';
            cctx.fillRect(0, 0, width, height);
            cctx.imageSmoothingEnabled = false;
            cctx.drawImage(img, 0, 0, width, height);

            const pixels = cctx.getImageData(0, 0, width, height).data;
            const widthBytes = width / 8;
            const bytes = [
                0x1D, 0x76, 0x30, 0x00,
                widthBytes & 0xFF, (widthBytes >> 8) & 0xFF,
                height & 0xFF, (height >> 8) & 0xFF,
            ];

            for (let y = 0; y < height; y++) {
                for (let xb = 0; xb < widthBytes; xb++) {
                    let b = 0;
                    for (let bit = 0; bit < 8; bit++) {
                        const x = xb * 8 + bit;
                        const idx = (y * width + x) * 4;
                        const lum = 0.299 * pixels[idx] + 0.587 * pixels[idx + 1] + 0.114 * pixels[idx + 2];
                        if (lum < 185) {
                            b |= (0x80 >> bit);
                        }
                    }
                    bytes.push(b);
                }
            }

            return bytes;
        }

        // Bangun perintah Raw ESC/POS 80mm (48 kolom Font A) untuk cetak instan < 0.5 detik
        async function buildEscPosReceiptBase64(data) {
            const cols = 48;
            const out = [];
            const push = (arr) => { for (let i = 0; i < arr.length; i++) out.push(arr[i]); };
            const line = (text = '') => push(asciiBytes(text + '\n'));

            // ESC @ (Init printer)
            push([0x1B, 0x40]);

            // Center align untuk logo + kop RS
            push([0x1B, 0x61, 0x01]);
            const logoBytes = await getEscPosLogoBytes(data.kop && data.kop.logo_data_uri);
            if (logoBytes.length > 0) {
                push(logoBytes);
                line('');
            }

            // Bold ON untuk nama RS
            push([0x1B, 0x45, 0x01]);
            wrapPlainText((data.kop && data.kop.nama_instansi) || 'RUMAH SAKIT UMUM NIRWANA', cols)
                .forEach((l) => line(l));
            push([0x1B, 0x45, 0x00]);

            if (data.kop && data.kop.alamat_lengkap) {
                wrapPlainText(data.kop.alamat_lengkap, cols).forEach((l) => line(l));
            }
            if (data.kop && data.kop.kontak) {
                line(data.kop.kontak);
            }
            if (data.kop && data.kop.email) {
                line('E-mail : ' + data.kop.email);
            }

            // Garis ganda pemisah kop
            push([0x1B, 0x61, 0x00]); // Left align
            line('='.repeat(cols));

            // Identitas pasien (tanpa No. Rawat & No. Resep)
            const metaRows = [
                ['Nama Pasien', data.resep.nm_pasien],
                ['No. R.M.', data.resep.no_rkm_medis],
                ['Penanggung', data.resep.penanggung],
                ['Pemberi Resep', data.resep.pemberi_resep],
            ];
            const labelWidth = 14;
            const valueWidth = cols - labelWidth - 2; // 32 char
            metaRows.forEach(([label, val]) => {
                const wrapped = wrapPlainText(val, valueWidth);
                line(label.padEnd(labelWidth, ' ') + ': ' + wrapped[0]);
                for (let i = 1; i < wrapped.length; i++) {
                    line(' '.repeat(labelWidth + 2) + wrapped[i]);
                }
            });

            line('-'.repeat(cols));

            // Daftar obat non-racikan & kelompok racikan (tanpa harga)
            const items = Array.isArray(data.items) ? data.items : [];
            const racikan = Array.isArray(data.racikan) ? data.racikan : [];
            if (items.length === 0 && racikan.length === 0) {
                push([0x1B, 0x61, 0x01]);
                line('(Belum ada item obat tercatat. Cek di Khanza.)');
                push([0x1B, 0x61, 0x00]);
            } else {
                items.forEach((item) => {
                    const rPrefix = 'R/ ';
                    const qtyText = item.kode_sat ? `${item.jml_formatted} ${item.kode_sat}` : `${item.jml_formatted}`;
                    const qtyCol = Math.max(qtyText.length + 1, 12);
                    const nameCol = Math.max(12, cols - rPrefix.length - qtyCol);
                    const nameLines = wrapPlainText(item.nama_brng, nameCol);

                    line(rPrefix + nameLines[0].padEnd(nameCol, ' ') + qtyText.padStart(qtyCol, ' '));
                    for (let i = 1; i < nameLines.length; i++) {
                        line('   ' + nameLines[i]);
                    }
                    if (item.aturan_pakai) {
                        wrapPlainText(item.aturan_pakai, cols - 3).forEach((al) => {
                            line('   ' + al);
                        });
                    }
                });

                racikan.forEach((grup) => {
                    const rPrefix = 'R/ ';
                    const headerQty = [grup.jml_dr_formatted, grup.satuan_racik].filter(Boolean).join(' ');
                    const qtyCol = Math.max(headerQty.length + 1, 12);
                    const nameCol = Math.max(12, cols - rPrefix.length - qtyCol);
                    const judulLines = wrapPlainText(grup.judul || 'Racikan', nameCol);

                    push([0x1B, 0x45, 0x01]);
                    line(rPrefix + judulLines[0].padEnd(nameCol, ' ') + headerQty.padStart(qtyCol, ' '));
                    for (let i = 1; i < judulLines.length; i++) {
                        line('   ' + judulLines[i]);
                    }
                    push([0x1B, 0x45, 0x00]);

                    const details = Array.isArray(grup.detail) ? grup.detail : [];
                    details.forEach((bahan) => {
                        const bahanLabel = bahan.takaran
                            ? `- ${bahan.nama_brng} (${bahan.takaran})`
                            : `- ${bahan.nama_brng}`;
                        const bahanQty = bahan.kode_sat
                            ? `${bahan.jml_formatted} ${bahan.kode_sat}`
                            : `${bahan.jml_formatted}`;
                        const bQtyCol = Math.max(bahanQty.length + 1, 10);
                        const bNameCol = Math.max(12, cols - 3 - bQtyCol);
                        const bLines = wrapPlainText(bahanLabel, bNameCol);
                        line('   ' + bLines[0].padEnd(bNameCol, ' ') + bahanQty.padStart(bQtyCol, ' '));
                        for (let i = 1; i < bLines.length; i++) {
                            line('     ' + bLines[i]);
                        }
                    });

                    if (grup.aturan_pakai) {
                        wrapPlainText(grup.aturan_pakai, cols - 3).forEach((al) => line('   ' + al));
                    }
                    if (grup.keterangan) {
                        wrapPlainText(`Ket: ${grup.keterangan}`, cols - 3).forEach((kl) => line('   ' + kl));
                    }
                });
            }

            // Tanggal & slot kosong TTD dokter (persiapan QR TTE tahap 2)
            line('');
            const sigBlockWidth = 28;
            const sigIndent = ' '.repeat(cols - sigBlockWidth);
            const centerInSig = (txt) => {
                const s = String(txt || '').trim();
                if (s.length >= sigBlockWidth) return sigIndent + s.slice(0, sigBlockWidth);
                const padLeft = Math.floor((sigBlockWidth - s.length) / 2);
                return sigIndent + ' '.repeat(padLeft) + s;
            };

            const kabupaten = (data.kop && data.kop.kabupaten) ? data.kop.kabupaten : 'Banjarbaru';
            line(centerInSig(`${kabupaten}, ${data.tanggal_resep}`));

            // QR TTE raster (168px) atau ruang kosong 5 baris
            const qrRasterBytes = data.tte_qr_data_uri
                ? await imageDataUriToEscPosRaster(data.tte_qr_data_uri, 168)
                : [];
            if (qrRasterBytes.length > 0) {
                push([0x1B, 0x61, 0x02]); // Right align blok QR
                push(qrRasterBytes);
                line('');
                push([0x1B, 0x61, 0x00]); // Kembali left align
            } else {
                line('');
                line('');
                line('');
                line('');
                line('');
            }

            push([0x1B, 0x45, 0x01]); // Bold ON nama dokter
            wrapPlainText(data.resep.pemberi_resep, sigBlockWidth).forEach((l) => line(centerInSig(l)));
            push([0x1B, 0x45, 0x00]);

            // Feed + Auto-Cut (GS V 66 0)
            line('');
            line('');
            line('');
            push([0x1D, 0x56, 0x42, 0x00]);

            return bytesToBase64(out);
        }

        // Cetak struk resep thermal 80mm (QZ Tray Raw ESC/POS atau Canvas PNG -> auto-fallback iframe)
        async function printResep(kodePermintaan) {
            if (UNIT !== 'apotek' || !kodePermintaan) return;
            const trimmed = String(kodePermintaan).trim();
            if (!trimmed) return;

            if (QZ_ENABLED && typeof qz !== 'undefined') {
                try {
                    const t0 = performance.now();
                    configureQzSecurity();
                    if (!qz.websocket.isActive()) {
                        await qz.websocket.connect({ retries: 1, delay: 0.5 });
                        setPrinterStatus(true, `Printer: ${QZ_PRINTER_NAME} (Silent)`);
                    }

                    const encoded = encodeURIComponent(trimmed);
                    const [dataRes, printer] = await Promise.all([
                        fetch(`${PRINT_RESEP_BASE_URL}/${encoded}/data?t=${Date.now()}`, {
                            headers: { 'Accept': 'application/json' }
                        }),
                        resolveQzPrinter()
                    ]);
                    const tFetch = performance.now();

                    if (!dataRes.ok) {
                        throw new Error(`Gagal memuat data resep (HTTP ${dataRes.status})`);
                    }

                    const payload = await dataRes.json();

                    if (QZ_PRINT_MODE === 'raw-raster') {
                        const base64Raster = await buildEscPosRasterFromCanvasBase64(payload, QZ_PAPER_WIDTH_MM);
                        const tBuild = performance.now();

                        const config = qz.configs.create(printer);
                        await qz.print(config, [{
                            type: 'raw',
                            format: 'command',
                            flavor: 'base64',
                            data: base64Raster
                        }]);
                        const tPrint = performance.now();

                        console.info(
                            `[QZ HYBRID ${trimmed}] fetch+printer: ${Math.round(tFetch - t0)}ms | raster: ${Math.round(tBuild - tFetch)}ms | qz.print: ${Math.round(tPrint - tBuild)}ms | total: ${Math.round(tPrint - t0)}ms`
                        );
                        return;
                    }

                    if (QZ_PRINT_MODE === 'raw') {
                        const base64EscPos = await buildEscPosReceiptBase64(payload);
                        const tBuild = performance.now();

                        const config = qz.configs.create(printer);
                        await qz.print(config, [{
                            type: 'raw',
                            format: 'command',
                            flavor: 'base64',
                            data: base64EscPos
                        }]);
                        const tPrint = performance.now();

                        console.info(
                            `[QZ RAW ${trimmed}] fetch+printer: ${Math.round(tFetch - t0)}ms | escpos: ${Math.round(tBuild - tFetch)}ms | qz.print: ${Math.round(tPrint - tBuild)}ms | total: ${Math.round(tPrint - t0)}ms`
                        );
                        return;
                    }

                    const rendered = await renderResepCanvas(payload, QZ_PAPER_WIDTH_MM);
                    const pngBase64 = rendered.canvas.toDataURL('image/png').replace(/^data:image\/png;base64,/, '');
                    const tCanvas = performance.now();

                    const config = qz.configs.create(printer, {
                        size: { width: QZ_PAPER_WIDTH_MM, height: rendered.heightMm },
                        units: 'mm',
                        margins: 0,
                        density: 203,
                        interpolation: 'nearest-neighbor',
                        scaleContent: true
                    });

                    await qz.print(config, [{
                        type: 'pixel',
                        format: 'image',
                        flavor: 'base64',
                        data: pngBase64
                    }]);
                    const tPrint = performance.now();

                    console.info(
                        `[QZ IMG ${trimmed}] fetch+printer: ${Math.round(tFetch - t0)}ms | canvas: ${Math.round(tCanvas - tFetch)}ms | qz.print: ${Math.round(tPrint - tCanvas)}ms | total: ${Math.round(tPrint - t0)}ms`
                    );
                    return;
                } catch (err) {
                    cachedQzPrinter = null;
                    console.warn('Silent print QZ Tray gagal, fallback ke iframe browser:', err);
                    setPrinterStatus(false, 'Printer: Mode Browser');
                }
            }

            printResepViaIframe(trimmed);
        }

        if (UNIT === 'apotek') {
            initQzTray();
        }

        // Acknowledge Alarm (Optimistic Update)
        async function acknowledgeAlarm(id) {
            const alarmItem = activeAlarmsMap.get(id);
            const cardEl = document.getElementById(`alarm-card-${id}`);
            const kodePermintaan = alarmItem
                ? alarmItem.kode_permintaan
                : (cardEl ? cardEl.dataset.kodePermintaan : null);

            if (UNIT === 'apotek' && kodePermintaan) {
                printResep(kodePermintaan);
            }

            // Optimistic update: remove immediately from map and UI
            activeAlarmsMap.delete(id);
            renderMainActiveList();
            if (activeAlarmsMap.size === 0) {
                stopAlarmSoundLoop();
                stopTitleBlink();
            }

            // Update row in history table & state list if present
            const nowStr = new Date().toLocaleTimeString('id-ID', { hour12: false });
            currentHistoryList = currentHistoryList.map((item) => {
                if (item.id === id) {
                    return { ...item, is_ack: true, status: 'selesai', waktu_selesai: nowStr };
                }
                return item;
            });

            const historyRow = document.getElementById(`history-row-${id}`);
            if (historyRow) {
                const cells = historyRow.getElementsByTagName('td');
                if (cells.length >= 8) {
                    cells[6].textContent = nowStr;
                    cells[7].innerHTML = '<span class="badge-ack-done">✓ Selesai</span>';
                }
            }

            try {
                const res = await fetch(`${ACK_BASE_URL}/${id}/ack`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                if (!res.ok) {
                    console.warn(`Gagal acknowledge ID ${id} di server:`, res.status);
                }
            } catch (err) {
                console.error(`Error saat mengirim ack ID ${id}:`, err);
            }
        }

        // Helper escape HTML
        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Start polling interval
        pollingTimer = setInterval(fetchPoll, POLL_INTERVAL);
    </script>
</body>
</html>
