<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Confirmations List</title>
    <style>
        /* ────────────────────────────────────────────────
           NOTE: This template avoids flexbox/grid/CSS vars
           on purpose — dompdf / wkhtmltopdf render engines
           only reliably support block/table/inline-block
           layout. Using flex (as in the original) silently
           breaks alignment in real PDF output even though
           it looks fine in a browser preview.
           ──────────────────────────────────────────────── */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 11px;
            color: #2d3341;
            background: #ffffff;
        }

        .page {
            padding: 36px 40px 30px 40px;
        }

        /* ── Letterhead ── */
        .letterhead {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .letterhead td {
            vertical-align: bottom;
            padding-bottom: 14px;
            border-bottom: 2.5px solid #16324f;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            background: #16324f;
            color: #ffffff;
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
            color: #16324f;
            letter-spacing: 0.2px;
            margin-left: 10px;
            vertical-align: top;
            line-height: 34px;
        }

        .doc-title {
            font-size: 9px;
            font-weight: 700;
            color: #8a93a3;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            margin-top: 3px;
        }

        .doc-title-main {
            font-size: 15px;
            font-weight: 700;
            color: #16324f;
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

        /* ── Summary Stat Strip ── */
        .stats {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 20px 0 22px 0;
        }

        .stats td {
            width: 20%;
            border: 1px solid #e3e7ee;
            border-top: 3px solid #c7cdd8;
            border-radius: 3px;
            padding: 10px 0 9px 0;
            text-align: center;
            background: #fafbfc;
        }

        .stats td.total {
            border-top-color: #16324f;
        }

        .stats td.pending {
            border-top-color: #94a3b8;
        }

        .stats td.postponed {
            border-top-color: #d69e2e;
        }

        .stats td.completed {
            border-top-color: #1e9e6f;
        }

        .stats td.cancelled {
            border-top-color: #c53030;
        }

        .stat-value {
            font-size: 19px;
            font-weight: 700;
            color: #16324f;
        }

        .stat-label {
            font-size: 8px;
            font-weight: 700;
            color: #9199a8;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 2px;
        }

        /* ── Section label ── */
        .section-title {
            font-size: 9.5px;
            font-weight: 700;
            color: #16324f;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e3e7ee;
            margin-bottom: 10px;
        }

        /* ── Table ── */
        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data thead th {
            background-color: #16324f;
            color: #ffffff;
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

        .lead-name {
            font-weight: 700;
            color: #16324f;
        }

        .lead-number {
            font-size: 9px;
            color: #9199a8;
        }

        .date-main {
            font-weight: 600;
            color: #2d3341;
        }

        .date-time {
            font-size: 9px;
            color: #9199a8;
        }

        .idx {
            color: #b0b6c2;
            font-size: 9.5px;
        }

        /* ── Status badges (table-cell based, not border-radius reliant) ── */
        .badge {
            display: inline-block;
            padding: 3px 9px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-radius: 9px;
            border: 1px solid;
        }

        .badge-pending {
            background: #f0f1f4;
            color: #4a5468;
            border-color: #d3d8e0;
        }

        .badge-postponed {
            background: #fdf3dd;
            color: #92650a;
            border-color: #f0d488;
        }

        .badge-completed {
            background: #e2f6ec;
            color: #146c48;
            border-color: #9adcbb;
        }

        .badge-cancelled {
            background: #fbe6e6;
            color: #9b1c1c;
            border-color: #eeadad;
        }

        .action-chip {
            display: inline-block;
            padding: 2px 8px;
            font-size: 9px;
            font-weight: 600;
            background: #eaf1fb;
            color: #1c4e8f;
            border: 1px solid #c3d8f2;
            border-radius: 8px;
        }

        .no-action {
            color: #d3d8e0;
        }

        .empty-row td {
            text-align: center;
            padding: 46px 12px;
            color: #9199a8;
            font-style: italic;
            border-bottom: none;
        }

        /* ── Footer ── */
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
            color: #16324f;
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

        {{-- ── Letterhead ── --}}
        <table class="letterhead">
            <tr>
                <td style="width: 60%;">
                    <span class="brand-mark">CL</span>
                    <span class="brand-name">Lineout Wala</span>
                    <div class="doc-title-main" style="margin-top: 6px;">Confirmations List</div>
                    <div class="doc-title">Lead Confirmation Report &middot; All Records</div>
                </td>
                <td style="width: 40%;" class="meta-right">
                    Generated On<br>
                    <span class="meta-value">{{ now()->format('d M Y, h:i A') }}</span><br>
                    Prepared By<br>
                    <span class="meta-value">{{ auth()->user()->name ?? 'System' }}</span>
                </td>
            </tr>
        </table>

        {{-- ── Summary Stats ── --}}
        @php
        $total = $confirmations->count();
        $pending = $confirmations->where('status', 'pending')->count();
        $postponed = $confirmations->where('status', 'postponed')->count();
        $completed = $confirmations->where('status', 'completed')->count();
        $cancelled = $confirmations->where('status', 'cancelled')->count();
        @endphp

        <table class="stats">
            <tr>
                <td class="total">
                    <div class="stat-value">{{ $total }}</div>
                    <div class="stat-label">Total</div>
                </td>
                <td class="pending">
                    <div class="stat-value">{{ $pending }}</div>
                    <div class="stat-label">Pending</div>
                </td>
                <td class="postponed">
                    <div class="stat-value">{{ $postponed }}</div>
                    <div class="stat-label">Postponed</div>
                </td>
                <td class="completed">
                    <div class="stat-value">{{ $completed }}</div>
                    <div class="stat-label">Completed</div>
                </td>
                <td class="cancelled">
                    <div class="stat-value">{{ $cancelled }}</div>
                    <div class="stat-label">Cancelled</div>
                </td>
            </tr>
        </table>

        {{-- ── Records Table ── --}}
        <p class="section-title">Confirmation Records</p>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 27%;">Lead</th>
                    <th style="width: 19%;">Reminder Date</th>
                    <th style="width: 13%;">Status</th>
                    <th style="width: 15%;">Last Action</th>
                    <th style="width: 21%;">Updated</th>
                </tr>
            </thead>
            <tbody>
                @forelse($confirmations as $index => $confirmation)
                <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>
                        <div class="lead-name">{{ $confirmation->lead->name }}</div>
                        <div class="lead-number">#{{ $confirmation->lead->lead_number }}</div>
                    </td>
                    <td>
                        <div class="date-main">{{ $confirmation->reminder_date->format('d M Y') }}</div>
                        <div class="date-time">{{ $confirmation->reminder_date->format('h:i A') }}</div>
                    </td>
                    <td>
                        <span class="badge badge-{{ $confirmation->status }}">
                            {{ ucfirst($confirmation->status) }}
                        </span>
                    </td>
                    <td>
                        @if ($confirmation->action)
                        <span class="action-chip">{{ ucfirst($confirmation->action) }}</span>
                        @else
                        <span class="no-action">&mdash;</span>
                        @endif
                    </td>
                    <td>
                        <div class="date-main">{{ $confirmation->updated_at->format('d M Y') }}</div>
                        <div class="date-time">{{ $confirmation->updated_at->format('h:i A') }}</div>
                    </td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="6">No confirmations found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- ── Footer ── --}}
        <div class="footer">
            <table>
                <tr>
                    <td class="disclaimer">This is a system-generated report. Do not alter.</td>
                    <td class="total-count">Total Records: {{ $total }}</td>
                </tr>
            </table>
        </div>

    </div>
</body>

</html>