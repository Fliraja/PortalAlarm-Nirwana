<?php

return [
    'units' => [
        'lab' => [
            'label' => 'Lab',
            'source_table' => 'permintaan_lab',
            'key_column' => 'noorder',
            'date_column' => 'tgl_permintaan',
            'time_column' => 'jam_permintaan',
            'doctor_column' => 'dokter_perujuk',
            'info_column' => 'informasi_tambahan',
        ],
        'radiologi' => [
            'label' => 'Radiologi',
            'source_table' => 'permintaan_radiologi',
            'key_column' => 'noorder',
            'date_column' => 'tgl_permintaan',
            'time_column' => 'jam_permintaan',
            'doctor_column' => 'dokter_perujuk',
            'info_column' => 'informasi_tambahan',
        ],
        'apotek' => [
            'label' => 'Apotek',
            'source_table' => 'resep_obat',
            'key_column' => 'no_resep',
            'date_column' => 'tgl_peresepan',
            'time_column' => 'jam_peresepan',
            'doctor_column' => 'kd_dokter',
            'info_column' => 'status',
        ],
    ],
    'poll_interval_ms' => env('ALARM_POLL_INTERVAL_MS', 7000),
    'apotek_print' => [
        'qz_enabled' => filter_var(env('APOTEK_QZ_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'qz_mode' => env('APOTEK_QZ_MODE', 'raw-raster'), // 'raw-raster' (hybrid cepat+rapi) | 'raw' (teks ESC/POS) | 'image' (Canvas GDI)
        'printer_name' => env('APOTEK_PRINTER_NAME', 'XH-80UL'),
        'paper_width_mm' => (int) env('APOTEK_PRINTER_WIDTH_MM', 80),
        'certificate_path' => env('QZ_CERTIFICATE_PATH', storage_path('app/qz/digital-certificate.txt')),
        'private_key_path' => env('QZ_PRIVATE_KEY_PATH', storage_path('app/qz/private-key.pem')),
        'tte_qr_enabled' => filter_var(env('APOTEK_TTE_QR_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'tte_qr_base_url' => rtrim((string) env('APOTEK_TTE_QR_URL', 'https://tte.rsunirwana.id/v/'), '/') . '/',
    ],
];
