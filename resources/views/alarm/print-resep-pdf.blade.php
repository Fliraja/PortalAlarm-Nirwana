<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resep Apotek - {{ $resep->no_rkm_medis }}</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 12mm 14mm;
        }

        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10.5pt;
            line-height: 1.4;
            color: #000000;
            margin: 0;
            padding: 0;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000000;
            margin-bottom: 10px;
        }

        .kop-table td {
            vertical-align: middle;
            padding-bottom: 8px;
        }

        .kop-logo-cell {
            width: 18mm;
            text-align: left;
        }

        .kop-logo {
            width: 16mm;
            height: auto;
        }

        .kop-text-cell {
            text-align: center;
        }

        .kop-title {
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .kop-sub {
            font-size: 8.5pt;
            line-height: 1.35;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .meta-table td {
            padding: 2px 0;
            vertical-align: top;
            font-size: 10pt;
        }

        .meta-label {
            width: 30mm;
            white-space: nowrap;
        }

        .meta-colon {
            width: 4mm;
            text-align: center;
        }

        .meta-value {
            font-weight: bold;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            border-top: 1px solid #000000;
            margin-top: 4px;
        }

        .items-table td {
            padding: 4px 0;
            vertical-align: top;
            font-size: 10pt;
        }

        .r-header {
            font-weight: bold;
            font-size: 10.5pt;
            padding-top: 6px;
            padding-bottom: 2px;
        }

        .col-no {
            width: 9mm;
            white-space: nowrap;
            font-weight: bold;
        }

        .col-name {
            padding-right: 8px;
        }

        .item-aturan {
            font-size: 9pt;
            margin-top: 2px;
        }

        .racik-judul {
            font-weight: bold;
        }

        .racik-bahan-row td {
            padding-top: 1px;
            padding-bottom: 1px;
            font-size: 9pt;
        }

        .racik-meta-row td {
            padding-top: 2px;
            padding-bottom: 5px;
            font-size: 9pt;
        }

        .col-qty {
            width: 28mm;
            text-align: right;
            white-space: nowrap;
            font-weight: bold;
        }

        .empty-items {
            padding: 10px 0;
            text-align: center;
            font-size: 9.5pt;
            border-bottom: 1px dashed #000000;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        .signature-spacer {
            width: 45%;
        }

        .signature-cell {
            width: 55%;
            text-align: center;
            font-size: 9.5pt;
        }

        .tte-qr-slot {
            min-height: 22mm;
            padding: 3px 0;
        }

        .tte-qr-img {
            width: 22mm;
            height: 22mm;
        }

        .signature-doctor {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <table class="kop-table">
        <tr>
            @if(! empty($kop['logo_data_uri']))
                <td class="kop-logo-cell">
                    <img class="kop-logo" src="{{ $kop['logo_data_uri'] }}" alt="Logo {{ $kop['nama_instansi'] }}">
                </td>
            @endif
            <td class="kop-text-cell">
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
            </td>
        </tr>
    </table>

    <table class="meta-table">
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
    </table>

    @php
        $racikan = $racikan ?? collect();
    @endphp
    <table class="items-table">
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
    </table>

    <table class="signature-table">
        <tr>
            <td class="signature-spacer"></td>
            <td class="signature-cell">
                <div>{{ $kop['kabupaten'] }}, {{ $tanggalResep }}</div>
                <div class="tte-qr-slot" data-no-resep="{{ $resep->no_resep }}" data-kd-dokter="{{ $resep->kd_dokter }}">
                    @if(! empty($tteQr['data_uri']))
                        <img class="tte-qr-img" src="{{ $tteQr['data_uri'] }}" alt="QR TTE Dokter">
                    @endif
                </div>
                <div class="signature-doctor">{{ $resep->pemberi_resep }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
