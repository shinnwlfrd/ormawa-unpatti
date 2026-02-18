<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Program Kerja {{ $program->title }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0 0 5px;
            text-transform: uppercase;
        }
        .header h2 {
            font-size: 14px;
            margin: 0 0 5px;
            font-weight: normal;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            color: #1a56db;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 4px;
            background-color: #e5e7eb;
            color: #374151;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9fafb;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $program->organization->name }}</h1>
        <h2>Fakultas {{ $program->organization->faculty }}</h2>
        <p>Program Kerja Periode {{ $program->period->name }}</p>
    </div>

    <div class="section">
        <div class="section-title">Informasi Dasar</div>
        <table>
            <tr>
                <th width="150">Nama Program</th>
                <td>{{ $program->title }}</td>
            </tr>
            <tr>
                <th>Divisi Penanggung Jawab</th>
                <td>
                    @foreach($program->divisions as $div)
                    <span class="badge">{{ $div->name }}</span>
                    @endforeach
                </td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ $program->description ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tujuan</th>
                <td>{{ $program->objective ?? '-' }}</td>
            </tr>
        </table>
    </div>

    @if($program->priorityPrograms->isNotEmpty())
    <div class="section">
        <div class="section-title">Program Prioritas</div>
        <table>
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>Nama Program</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($program->priorityPrograms as $index => $pp)
                <tr>
                    <td style="text-align: center">{{ $index + 1 }}</td>
                    <td>{{ $pp->program_name }}</td>
                    <td>{{ $pp->description }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($program->activityMatrices->isNotEmpty())
    <div class="section">
        <div class="section-title">Matriks Kegiatan</div>
        <table>
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>Nama Kegiatan</th>
                    <th>Tujuan</th>
                    <th>Indikator</th>
                    <th>Target</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($program->activityMatrices as $index => $am)
                <tr>
                    <td style="text-align: center">{{ $index + 1 }}</td>
                    <td>{{ $am->activity_name }}</td>
                    <td>{{ $am->objective }}</td>
                    <td>{{ $am->indicator }}</td>
                    <td>{{ $am->target }}</td>
                    <td>{{ $am->timeline }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($program->budgetDetails->isNotEmpty())
    <div class="section">
        <div class="section-title">Rincian Anggaran</div>
        <table>
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>Item</th>
                    <th width="60" class="text-right">Qty</th>
                    <th width="60" class="text-right">Satuan</th>
                    <th width="100" class="text-right">Harga Satuan</th>
                    <th width="100" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($program->budgetDetails as $index => $bd)
                <tr>
                    <td style="text-align: center">{{ $index + 1 }}</td>
                    <td>{{ $bd->item }}</td>
                    <td class="text-right">{{ $bd->quantity }}</td>
                    <td class="text-right">{{ $bd->unit }}</td>
                    <td class="text-right">Rp {{ number_format($bd->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($bd->total_cost, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="5" class="text-right">Total Anggaran</td>
                    <td class="text-right">Rp {{ number_format($totalBudget, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    @endif

    <div style="margin-top: 50px; text-align: right;">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
