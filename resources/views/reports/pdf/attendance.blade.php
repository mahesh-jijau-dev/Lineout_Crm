<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 11px;
            color: #2d3341;
        }
        .page {
            padding: 36px 40px 30px 40px;
        }
        .letterhead {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .letterhead td {
            vertical-align: bottom;
            padding-bottom: 14px;
            border-bottom: 2.5px solid #4f46e5;
        }
        .brand-mark {
            width: 34px;
            height: 34px;
            background: #4f46e5;
            color: #fff;
            text-align: center;
            font-size: 15px;
            font-weight: 700;
            line-height: 34px;
            border-radius: 4px;
            display: inline-block;
        }
        .brand-name {
            display: inline-block;
            font-size: 18px;
            font-weight: 700;
            color: #4f46e5;
            margin-left: 10px;
            vertical-align: top;
            line-height: 34px;
        }
        .doc-title-main {
            font-size: 15px;
            font-weight: 700;
            color: #4f46e5;
            margin-top: 6px;
        }
        .doc-title {
            font-size: 9px;
            font-weight: 700;
            color: #8a93a3;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            margin-top: 3px;
        }
        .meta-right {
            text-align: right;
            font-size: 9.5px;
            color: #8a93a3;
            line-height: 1.6;
        }
        .meta-right .meta-value {
            color: #2d3341;
            font-weight: 600;
        }
        .stats {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 20px 0 22px 0;
        }
        .stats td {
            border: 1px solid #e3e7ee;
            border-top: 3px solid #c7cdd8;
            border-radius: 3px;
            padding: 10px 0 9px 0;
            text-align: center;
            background: #fafbfc;
        }
        .stat-value {
            font-size: 18px;
            font-weight: 700;
        }
        .stat-label {
            font-size: 8px;
            font-weight: 700;
            color: #9199a8;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 2px;
        }
        .filters-note {
            font-size: 9px;
            color: #9199a8;
            margin-bottom: 14px;
        }
        .filters-note b {
            color: #4a5468;
        }
        .section-title {
            font-size: 9.5px;
            font-weight: 700;
            color: #4f46e5;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e3e7ee;
            margin-bottom: 10px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        table.data thead th {
            background-color: #4f46e5;
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        table.data tbody td {
            padding: 8px 10px;
            color: #2d3341;
            border-bottom: 1px solid #eef0f4;
        }
        table.data tbody tr.alt td {
            background-color: #f8f9fb;
        }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-radius: 9px;
            border: 1px solid;
            background: #f0f1f4;
            color: #4a5468;
            border-color: #d3d8e0;
        }
        .badge-present {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }
        .badge-absent {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }
        .badge-late {
            background: #fffbeb;
            color: #d97706;
            border-color: #fed7aa;
        }
        .badge-half_day {
            background: #eff6ff;
            color: #2563eb;
            border-color: #bfdbfe;
        }
        .badge-not_checked_in {
            background: #f8fafc;
            color: #334155;
            border-color: #cbd5e1;
        }
        .badge-checked_in {
            background: #ecfdf5;
            color: #16a34a;
            border-color: #86efac;
        }
        .badge-on_break {
            background: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }
        .badge-checked_out {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #93c5fd;
        }
        .empty-row td {
            text-align: center;
            padding: 46px 12px;
            color: #9199a8;
            font-style: italic;
            border-bottom: none;
        }
        .footer {
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid #e3e7ee;
        }
        .footer table {
            width: 100%;
        }
        .footer .disclaimer {
            font-size: 8.5px;
            color: #b0b6c2;
        }
        .footer .total-count {
            font-size: 9.5px;
            font-weight: 700;
            color: #4f46e5;
            text-align: right;
        }
        @page {
            margin: 0;
        }
        @media print {
            .page {
                padding: 24px 30px;
            }
            table.data thead {
                display: table-header-group;
            }
            table.data tbody tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <table class="letterhead">
            <tr>
                <td style="width: 60%;">
                    <span class="brand-mark">AR</span>
                    <span class="brand-name">Land Survey CRM</span>
                    <div class="doc-title-main">Attendance Report</div>
                    <div class="doc-title">Attendance Records and Statistics</div>
                </td>
                <td style="width: 40%;" class="meta-right">
                    Generated On<br>
                    <span class="meta-value">{{ now()->format('d M Y, h:i A') }}</span><br>
                    Prepared By<br>
                    <span class="meta-value">{{ auth()->user()->name ?? 'System' }}</span>
                </td>
            </tr>
        </table>

        @if(request('from_date') || request('to_date') || request('status'))
        <p class="filters-note">
            Filters applied:
            @if(request('from_date')) <b>From:</b> {{ request('from_date') }} @endif
            @if(request('to_date')) &nbsp; <b>To:</b> {{ request('to_date') }} @endif
            @if(request('status')) &nbsp; <b>Status:</b> {{ ucfirst(str_replace('_', ' ', request('status'))) }} @endif
        </p>
        @endif

        <table class="stats">
            <tr>
                <td style="border-top-color:#6b7280; width:20%;">
                    <div class="stat-value text-slate-900">{{ $stats['not_checked_in'] ?? 0 }}</div>
                    <div class="stat-label">Not Checked In</div>
                </td>
                <td style="border-top-color:#10b981; width:20%;">
                    <div class="stat-value text-emerald-700">{{ $stats['checked_in'] ?? 0 }}</div>
                    <div class="stat-label">Checked In</div>
                </td>
                <td style="border-top-color:#f59e0b; width:20%;">
                    <div class="stat-value text-amber-700">{{ $stats['on_break'] ?? 0 }}</div>
                    <div class="stat-label">On Break</div>
                </td>
                <td style="border-top-color:#3b82f6; width:20%;">
                    <div class="stat-value text-blue-700">{{ $stats['checked_out'] ?? 0 }}</div>
                    <div class="stat-label">Checked Out</div>
                </td>
                <td style="border-top-color:#6366f1; width:20%;">
                    <div class="stat-value text-indigo-700">{{ number_format($stats['total_hours'] ?? 0, 2) }}</div>
                    <div class="stat-label">Total Hours</div>
                </td>
            </tr>
        </table>

        <p class="section-title">Attendance Records</p>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 12%;">Date</th>
                    <th style="width: 20%;">Employee</th>
                    <th style="width: 15%;">Branch</th>
                    <th style="width: 12%;">Check In</th>
                    <th style="width: 12%;">Check Out</th>
                    <th style="width: 8%;">Hours</th>
                    <th style="width: 21%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $index => $attendance)
                <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                    <td>{{ $attendance->date->format('d M Y') }}</td>
                    <td>{{ $attendance->user?->name ?? '-' }}</td>
                    <td>{{ $attendance->branch?->name ?? '-' }}</td>
                    <td>{{ $attendance->check_in_time?->format('h:i A') ?? '-' }}</td>
                    <td>{{ $attendance->check_out_time?->format('h:i A') ?? '-' }}</td>
                    <td>{{ $attendance->total_hours ?? 0 }}</td>
                    <td><span class="badge badge-{{ $attendance->status }}">{{ ucfirst(str_replace('_', ' ', $attendance->status)) }}</span></td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="7">No attendance records found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <table>
                <tr>
                    <td class="disclaimer">This is a system-generated report. Do not alter.</td>
                    <td class="total-count">Total Records: {{ $attendances->count() }}</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
