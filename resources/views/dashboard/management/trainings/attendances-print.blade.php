<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Kehadiran Peserta - {{ $trainingClass->title }} ({{ $trainingClass->batch_name }})</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            margin: 0;
            padding: 20px;
            background: #f1f5f9;
        }
        .sheet {
            max-width: 1120px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px 28px 28px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }
        .toolbar {
            max-width: 1120px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-primary { background: #0c2a52; color: #ffffff; }
        .btn-secondary { background: #ffffff; color: #334155; border: 1px solid #cbd5e1; }
        .kop {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 4px solid #1d4ed8;
            padding-bottom: 10px;
            margin-bottom: 18px;
            gap: 16px;
        }
        .kop-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .kop-center {
            text-align: center;
            flex: 1;
        }
        .kop-center h1 {
            margin: 0;
            font-size: 19px;
            font-weight: 900;
            letter-spacing: 0.5px;
            color: #0c2a52;
        }
        .kop-center h2 {
            margin: 2px 0 4px;
            font-size: 16px;
            font-weight: 800;
            color: #111827;
        }
        .kop-center p {
            margin: 1px 0;
            font-size: 11px;
            color: #374151;
        }
        .doc-title {
            text-align: center;
            margin: 0 0 16px;
        }
        .doc-title h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .doc-title p {
            margin: 4px 0 0;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #1f2937;
            padding: 7px 8px;
            vertical-align: middle;
        }
        thead th {
            background: #bfdbfe;
            color: #0f172a;
            font-weight: 700;
            text-align: center;
        }
        td.col-no {
            width: 38px;
            text-align: center;
            font-weight: 600;
        }
        td.col-name {
            min-width: 180px;
            font-weight: 600;
        }
        td.col-inst {
            min-width: 170px;
        }
        td.col-date {
            text-align: center;
            min-width: 78px;
        }
        .check-mark {
            font-size: 15px;
            font-weight: 900;
            color: #047857;
            line-height: 1;
            display: block;
        }
        .check-time {
            font-size: 9px;
            color: #475569;
            margin-top: 2px;
            display: block;
        }
        .footer-bar {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 2px solid #1d4ed8;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #475569;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { box-shadow: none; padding: 0; max-width: 100%; }
            thead th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('dashboard.trainings.attendances.index', ['class_id' => $trainingClass->id]) }}" class="btn btn-secondary">
            &larr; Kembali ke Panel Absensi
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="sheet">
        <div class="kop">
            <img src="{{ asset('assets/logo/visi-academy.png') }}" alt="Visi Academy" class="kop-logo" onerror="this.style.visibility='hidden'">
            <div class="kop-center">
                <h1>VISILAB</h1>
                <h2>PT. VISI YOSINDO MEDIKAL</h2>
                <p>Head Office: Jl. Inpres No. 268 D, Marpoyan Damai, Pekanbaru, Riau</p>
                <p>Website: www.visiyosindo.com | Telp. (0761) 561593 | Hp. 0895-0724-0145</p>
            </div>
            <img src="{{ asset('assets/logo/visiyosindo.png') }}" alt="PT Visi Yosindo Medikal" class="kop-logo" onerror="this.style.visibility='hidden'">
        </div>

        <div class="doc-title">
            <h3>DAFTAR KEHADIRAN PESERTA</h3>
            <p>{{ $trainingClass->title }} {{ $trainingClass->batch_name ? '— ' . $trainingClass->batch_name : '' }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 38px;">No</th>
                    <th rowspan="2">Nama</th>
                    <th rowspan="2">Instansi</th>
                    <th colspan="{{ max(1, $sessions->count()) }}">Kehadiran</th>
                </tr>
                <tr>
                    @forelse($sessions as $session)
                        <th>{{ $session->session_date->format('d/m/Y') }}</th>
                    @empty
                        <th>Tanggal</th>
                    @endforelse
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $idx => $row)
                    <tr>
                        <td class="col-no">{{ $idx + 1 }}.</td>
                        <td class="col-name">{{ $row['name'] }}</td>
                        <td class="col-inst">{{ $row['institution'] ?: '-' }}</td>
                        @forelse($sessions as $session)
                            @php $rec = $row['records'][$session->id] ?? null; @endphp
                            <td class="col-date">
                                @if($rec)
                                    <span class="check-mark">&#10003;</span>
                                    @if($rec->source === 'student' && $rec->checked_in_at)
                                        <span class="check-time">{{ $rec->checked_in_at->format('H:i') }} WIB</span>
                                    @endif
                                @endif
                            </td>
                        @empty
                            <td class="col-date"></td>
                        @endforelse
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 3 + max(1, $sessions->count()) }}" style="text-align: center; padding: 24px; color: #64748b;">
                            Belum ada data kehadiran peserta untuk event ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer-bar">
            <span>www.visiyosindo.com &bull; Visi Academy Digital Attendance</span>
            <span>Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</span>
        </div>
    </div>
</body>
</html>
