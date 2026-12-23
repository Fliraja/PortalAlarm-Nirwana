<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Resep Apotek</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            background: {{ ! empty($qzMode) ? '#ffffff' : '#f1f5f9' }};
            color: #000000;
            font-family: Tahoma, Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.35;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .preview-toolbar {
            max-width: 80mm;
            margin: 12px auto 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 10px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .preview-label {
            font-size: 11px;
            font-weight: 700;
            color: #0f172a;
        }

        .btn-print-now {
            background: #0d7a4a;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            min-height: 36px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-print-now:hover {
            background: #095c37;
        }

        .btn-print-now:focus-visible {
            outline: 2px solid #0f172a;
            outline-offset: 2px;
        }

        .receipt-sheet {
            width: 80mm;
            margin: {{ ! empty($qzMode) ? '0' : '0 auto 16px' }};
            background: #ffffff;
            padding: {{ ! empty($qzMode) ? '2mm 4mm 4mm' : '3mm 4mm 5mm' }};
        }

        .receipt-content {
            width: 72mm;
            margin: 0 auto;
        }

        /* Kop Instansi */
        .kop {
            display: flex;
            align-items: center;
            gap: 6px;
            padding-bottom: 5px;
            border-bottom: 3px double #000000;
            margin-bottom: 6px;
        }

        .kop-logo {
            width: 12mm;
            height: auto;
            max-height: 12mm;
            object-fit: contain;
            flex-shrink: 0;
        }

        .kop-text {
            flex: 1;
            text-align: center;
        }

        .kop-title {
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 0.01em;
        }

        .kop-sub {
            font-size: 9px;
            line-height: 1.28;
            margin-top: 1px;
        }

        /* Identitas Pasien */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .meta-table td {
            padding: 1.5px 0;
            vertical-align: top;
            font-size: 10.5px;
        }

        .meta-label {
            width: 24mm;
            white-space: nowrap;
        }

        .meta-colon {
            width: 3mm;
            text-align: center;
        }

        .meta-value {
            word-break: break-word;
            font-weight: 600;
        }

        /* Daftar Obat */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            border-top: 1px solid #000000;
            padding-top: 4px;
            margin-top: 2px;
        }

        .items-table td {
            padding: 3px 0;
            vertical-align: top;
            font-size: 10.5px;
        }

        .col-no {
            width: 7mm;
            white-space: nowrap;
            font-weight: 700;
        }

        .col-name {
            padding-right: 4px;
            word-break: break-word;
        }

        .item-aturan {
            font-size: 9.5px;
            margin-top: 1px;
        }

        .racik-judul {
            font-weight: 700;
        }

        .racik-bahan-row td {
            padding-top: 1px;
            padding-bottom: 1px;
            font-size: 9.5px;
        }

        .racik-meta-row td {
            padding-top: 1px;
            padding-bottom: 4px;
            font-size: 9.5px;
        }

        .col-qty {
            text-align: right;
            white-space: nowrap;
            font-weight: 600;
        }

        .empty-items {
            padding: 8px 0;
            text-align: center;
            font-size: 10px;
            border-bottom: 1px dashed #000000;
        }

        /* Blok Tanggal & TTD Dokter (Persiapan TTE) */
        .signature-wrap {
            margin-top: 10px;
            display: flex;
            justify-content: flex-end;
        }

        .signature-block {
            width: 44mm;
            text-align: center;
            font-size: 10px;
        }

        .signature-date {
            margin-bottom: 2px;
        }

        .tte-qr-slot {
            min-height: 22mm;
            padding: 2px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tte-qr-img {
            width: 23mm;
            height: 23mm;
            display: block;
            image-rendering: pixelated;
        }

        .signature-doctor {
            font-weight: 700;
            line-height: 1.25;
            word-break: break-word;
        }

        @media print {
            html,
            body {
                width: 80mm;
                margin: 0;
                padding: 0;
                background: #ffffff;
                color: #000000;
            }

            .no-print {
                display: none !important;
            }

            .receipt-sheet {
                width: 80mm;
                margin: 0;
                padding: 2mm 4mm 4mm;
            }
        }
    </style>
</head>
<body>
    @if(empty($qzMode))
        <div class="preview-toolbar no-print">
            <span class="preview-label">Pratinjau Struk 80mm</span>
            <button type="button" class="btn-print-now" onclick="window.print()">Cetak Sekarang</button>
        </div>
    @endif

    <main class="receipt-sheet">
        <div class="receipt-content">
            <header class="kop">
                @if(! empty($kop['logo_data_uri']))
                    <img id="kop-logo-img" class="kop-logo" src="{{ $kop['logo_data_uri'] }}" alt="Logo {{ $kop['nama_instansi'] }}">
                @endif
                <div class="kop-text">
                    <div class="kop-title">{{ $kop['nama_instansi'] }}</div>
                    @if(! empty($kop['alamat_lengkap']))
                        <div class="kop-sub">{{ $kop['alamat_lengkap'] }}</div>
                    @endif
                    @if(! empty($kop['kontak']))
                        <div class="kop-sub">{{ $kop['kontak'] }}</div>
                    @endif
                    @if(! empty($kop['email']))
                        <div class="kop-sub">E-mail : {{ $kop['email'] }}</div>
                    @endif
                </div>
            </header>

            <table class="meta-table" aria-label="Identitas Pasien">
                <tbody>
                    <tr>
                        <td class="meta-label">Nama Pasien</td>
                        <td class="meta-colon">:</td>
                        <td class="meta-value">{{ $resep->nm_pasien }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">No. R.M.</td>
                        <td class="meta-colon">:</td>
                        <td class="meta-value">{{ $resep->no_rkm_medis }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Penanggung</td>
                        <td class="meta-colon">:</td>
                        <td class="meta-value">{{ $resep->penanggung }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Pemberi Resep</td>
                        <td class="meta-colon">:</td>
                        <td class="meta-value">{{ $resep->pemberi_resep }}</td>
                    </tr>
                </tbody>
            </table>

            @php
                $racikan = $racikan ?? collect();
            @endphp
            <table class="items-table" aria-label="Daftar Obat">
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td class="col-no">R/</td>
                            <td class="col-name">
                                <div>{{ $item['nama_brng'] }}</div>
                                @if(! empty($item['aturan_pakai']))
                                    <div class="item-aturan">{{ $item['aturan_pakai'] }}</div>
                                @endif
                            </td>
                            <td class="col-qty">{{ $item['jml_formatted'] }}{{ $item['kode_sat'] !== '' ? ' ' . $item['kode_sat'] : '' }}</td>
                        </tr>
                    @endforeach

                    @foreach($racikan as $grup)
                        <tr>
                            <td class="col-no">R/</td>
                            <td class="col-name racik-judul">{{ $grup['judul'] }}</td>
                            <td class="col-qty">{{ trim(($grup['jml_dr_formatted'] ?? '') . ' ' . ($grup['satuan_racik'] ?? '')) }}</td>
                        </tr>
                        @foreach($grup['detail'] as $bahan)
                            <tr class="racik-bahan-row">
                                <td class="col-no"></td>
                                <td class="col-name">- {{ $bahan['nama_brng'] }}{{ ! empty($bahan['takaran']) ? ' (' . $bahan['takaran'] . ')' : '' }}</td>
                                <td class="col-qty">{{ $bahan['jml_formatted'] }}{{ $bahan['kode_sat'] !== '' ? ' ' . $bahan['kode_sat'] : '' }}</td>
                            </tr>
                        @endforeach
                        @if(! empty($grup['aturan_pakai']) || ! empty($grup['keterangan']))
                            <tr class="racik-meta-row">
                                <td class="col-no"></td>
                                <td colspan="2" class="col-name">
                                    @if(! empty($grup['aturan_pakai']))
                                        <div>{{ $grup['aturan_pakai'] }}</div>
                                    @endif
                                    @if(! empty($grup['keterangan']))
                                        <div>Ket: {{ $grup['keterangan'] }}</div>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @endforeach

                    @if($items->isEmpty() && $racikan->isEmpty())
                        <tr>
                            <td colspan="3" class="empty-items">(Belum ada item obat tercatat. Periksa detail resep di Khanza.)</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <section class="signature-wrap" aria-label="Tanda Tangan Dokter">
                <div class="signature-block">
                    <div class="signature-date">{{ $kop['kabupaten'] }}, {{ $tanggalResep }}</div>
                    <div class="tte-qr-slot"
                         data-no-resep="{{ $resep->no_resep }}"
                         data-kd-dokter="{{ $resep->kd_dokter }}"
                         aria-label="Ruang tanda tangan elektronik dokter">
                        @if(! empty($tteQr['data_uri']))
                            <img id="tte-qr-img" class="tte-qr-img" src="{{ $tteQr['data_uri'] }}" alt="QR TTE Dokter">
                        @endif
                    </div>
                    <div class="signature-doctor">{{ $resep->pemberi_resep }}</div>
                </div>
            </section>
        </div>
    </main>

    @if($autoprint)
        <script>
            (function () {
                let printed = false;

                function triggerPrint() {
                    if (printed) return;
                    printed = true;
                    window.focus();
                    window.print();
                }

                window.addEventListener('load', function () {
                    const imgs = [
                        document.getElementById('kop-logo-img'),
                        document.getElementById('tte-qr-img')
                    ].filter((el) => el && !el.complete);

                    if (imgs.length > 0) {
                        let remaining = imgs.length;
                        const onDone = () => {
                            remaining -= 1;
                            if (remaining <= 0) triggerPrint();
                        };
                        imgs.forEach((img) => {
                            img.addEventListener('load', onDone, { once: true });
                            img.addEventListener('error', onDone, { once: true });
                        });
                        setTimeout(triggerPrint, 800);
                        return;
                    }
                    triggerPrint();
                });
            })();
        </script>
    @endif
</body>
</html>
