<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 24px;
            line-height: 1.45;
        }
        .header {
            border-bottom: 2px solid #3b49df;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .header-top {
            width: 100%;
            border-collapse: collapse;
        }
        .brand {
            font-size: 16px;
            font-weight: bold;
            color: #3b49df;
            margin: 0;
        }
        .subtitle {
            font-size: 10px;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin: 10px 0 2px 0;
        }
        .meta {
            font-size: 10px;
            color: #475569;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table thead th {
            background-color: #3b49df;
            color: #ffffff;
            text-align: left;
            padding: 7px 8px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border: 1px solid #3b49df;
        }
        table.data-table tbody td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
            word-wrap: break-word;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .empty-row {
            text-align: center;
            padding: 18px;
            color: #64748b;
            font-style: italic;
        }
        .footer {
            margin-top: 16px;
            font-size: 10px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-top">
            <tr>
                <td>
                    <p class="brand">Sistem Informasi Poliklinik</p>
                    <p class="subtitle">Laporan Resmi Data Master Administrasi</p>
                </td>
                <td class="text-right meta">
                    Dicetak: {{ $generatedAt }}<br>
                    Total Data: <strong>{{ count($rows) }}</strong>
                </td>
            </tr>
        </table>
        <div class="report-title">{{ $title }}</div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                @foreach($headers as $idx => $header)
                    <th class="{{ $idx === 0 ? 'text-center' : '' }}">{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $idx => $cell)
                        <td class="{{ $idx === 0 ? 'text-center' : '' }}">{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="empty-row">
                        Belum ada data yang tersedia untuk ditampilkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini digenerate otomatis oleh Sistem Informasi Poliklinik.
    </div>
</body>
</html>

