<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Perhitungan SAW BEM UHNP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff;
            color: #000;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            padding: 20px;
        }
        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .logo-kop {
            height: 90px;
            width: auto;
            object-fit: contain;
        }
        .title-kop h2 {
            font-size: 16pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .title-kop h3 {
            font-size: 14pt;
            font-weight: bold;
            margin: 3px 0;
            text-transform: uppercase;
        }
        .title-kop p {
            font-size: 10pt;
            margin: 0;
            font-style: italic;
        }
        .table-laporan {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 35px;
        }
        .table-laporan th, .table-laporan td {
            border: 1px solid #000 !important;
            padding: 8px 10px !important;
            font-size: 11pt;
        }
        .table-laporan th {
            background-color: #f2f2f2 !important;
            font-weight: bold;
            text-align: center;
        }
        .rank-badge {
            font-weight: bold;
        }
        .tanda-tangan-section {
            margin-top: 50px;
            page-break-inside: avoid;
        }
        .signature-box {
            text-align: center;
            width: 250px;
        }
        .signature-box p {
            margin-bottom: 75px;
        }
        .signature-box strong {
            text-decoration: underline;
        }
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .btn-print {
                display: none;
            }
            @page {
                size: A4;
                margin: 2cm;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Action Button for Manual Printing (only on screen) -->
    <div class="text-end mb-4 btn-print">
        <button onclick="window.print()" class="btn btn-primary px-4 py-2"><i class="bi bi-printer"></i> Cetak Laporan</button>
        <button onclick="window.close()" class="btn btn-secondary px-3 py-2">Tutup Halaman</button>
    </div>

    <!-- Kop Surat Resmi -->
    <div class="kop-surat d-flex align-items-center gap-4">
        <div>
            <img src="{{ asset('logo.png') }}" class="logo-kop" alt="Logo UHN">
        </div>
        <div class="title-kop text-center flex-grow-1">
            <h2>UNIVERSITAS HKBP NOMMENSEN</h2>
            <h3>PEMATANGSIANTAR</h3>
            <h4 class="fw-bold mb-1" style="font-size: 12pt; text-transform: uppercase;">PANITIA PEMILIHAN PENGURUS BEM</h4>
            <p>Jl. Sangnawaluh No. 4, Pematangsiantar, Sumatera Utara, Indonesia</p>
        </div>
    </div>

    <!-- Document Meta -->
    <div class="text-center mb-4">
        <h4 class="fw-bold mb-1" style="text-decoration: underline; text-transform: uppercase; font-size: 13pt;">SURAT KEPUTUSAN HASIL PERHITUNGAN REKOMENDASI KANDIDAT BEM</h4>
        <p class="mb-0 small">Nomor: B/{{ date('Y') }}/PEMILU-BEM/UHNP/V</p>
    </div>

    <div class="mb-4">
        <p>Berdasarkan hasil pemungutan suara serta penilaian kriteria menggunakan Sistem Pendukung Keputusan (SPK) dengan metode <strong>Simple Additive Weighting (SAW)</strong> pada periode aktif di bawah ini:</p>
        <table class="table table-borderless m-0 p-0" style="font-size: 11pt; width: auto;">
            <tr>
                <td class="py-1" style="width: 150px;"><strong>Nama Periode</strong></td>
                <td class="py-1">:</td>
                <td class="py-1">{{ $periodeAktif->nama }}</td>
            </tr>
            <tr>
                <td class="py-1"><strong>Tahun Akademik</strong></td>
                <td class="py-1">:</td>
                <td class="py-1">{{ $periodeAktif->tahun }}</td>
            </tr>
            <tr>
                <td class="py-1"><strong>Metode Perhitungan</strong></td>
                <td class="py-1">:</td>
                <td class="py-1">Simple Additive Weighting (SAW)</td>
            </tr>
            <tr>
                <td class="py-1"><strong>Tanggal Cetak</strong></td>
                <td class="py-1">:</td>
                <td class="py-1">{{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <!-- Main Ranking Table -->
    <h5 class="fw-bold mb-2" style="font-size: 11pt; text-transform: uppercase;">I. Peringkat Kelayakan Preferensi (Nilai Vi)</h5>
    <table class="table table-laporan">
        <thead>
            <tr>
                <th width="60">Rank</th>
                <th>Nama Calon Ketua BEM</th>
                <th>NIM</th>
                <th>Program Studi</th>
                <th>Fakultas</th>
                <th width="150">Skor Preferensi (Vi)</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @if($hasil && isset($hasil['ranking']))
                @foreach($hasil['ranking'] as $row)
                <tr>
                    <td class="text-center fw-bold">{{ $row['rank'] }}</td>
                    <td><strong>{{ $row['alternatif']->nama }}</strong></td>
                    <td class="text-center">{{ $row['alternatif']->nim }}</td>
                    <td>{{ $row['alternatif']->prodi }}</td>
                    <td>{{ $row['alternatif']->fakultas ?? '-' }}</td>
                    <td class="text-center fw-bold">{{ number_format($row['nilai'], 6) }}</td>
                    <td class="text-center">
                        @if($row['rank'] === 1)
                            <span class="badge bg-dark text-white rounded px-2 py-1" style="font-size:8pt;">REKOMENDASI UTAMA</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>

    <div class="mb-4">
        <p>Berdasarkan hasil kelayakan preferensi di atas, kandidat alternatif atas nama <strong>{{ $hasil['ranking'][0]['alternatif']->nama ?? '-' }}</strong> memperoleh nilai preferensi tertinggi sebesar <strong>{{ number_format($hasil['ranking'][0]['nilai'] ?? 0, 6) }}</strong> dan secara sistem direkomendasikan sebagai kandidat terbaik untuk menjabat sebagai Ketua BEM Universitas HKBP Nommensen Pematangsiantar.</p>
    </div>

    <!-- Tanda Tangan Section -->
    <div class="tanda-tangan-section d-flex justify-content-between">
        <div class="signature-box text-start">
            <p>Mengetahui,<br><strong>Dekan Fakultas / Rektor UHNP</strong></p>
            <br>
            <strong>( ___________________________ )</strong>
            <br>NIDN.
        </div>
        <div class="signature-box text-end">
            <p>Pematangsiantar, {{ now()->translatedFormat('d F Y') }}<br><strong>Ketua Panitia Pemilihan BEM</strong></p>
            <br>
            <strong>( ___________________________ )</strong>
            <br>NIM.
        </div>
    </div>

    <!-- Automatically Trigger Printing -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Auto open print window shortly after load
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
