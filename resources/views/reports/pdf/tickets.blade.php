<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ticket Report</title>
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
            border-bottom: 2.5px solid #3d2c6b;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            background: #3d2c6b;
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
            color: #3d2c6b;
            margin-left: 10px;
            vertical-align: top;
            line-height: 34px;
        }

        .doc-title-main {
            font-size: 15px;
            font-weight: 700;
            color: #3d2c6b;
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
            color: #3d2c6b;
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
            color: #3d2c6b;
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
            background-color: #3d2c6b;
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

        .ticket-number {
            font-weight: 700;
            color: #3d2c6b;
        }

        .idx {
            color: #b0b6c2;
            font-size: 9.5px;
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
        }

        .badge-assigned {
            background: #f0f1f4;
            color: #4a5468;
            border-color: #d3d8e0;
        }

        .badge-in_progress {
            background: #e3f0fd;
            color: #1c5a9e;
            border-color: #b7d8f5;
        }

        .badge-survey_running {
            background: #efe7fb;
            color: #5a3a9e;
            border-color: #cdb8ee;
        }

        .badge-verification {
            background: #fdf3dd;
            color: #92650a;
            border-color: #f0d488;
        }

        .badge-ready_for_closure {
            background: #fdeade;
            color: #a3520c;
            border-color: #f5c298;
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
            color: #3d2c6b;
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
                    <span class="brand-mark">TR</span>
                    <span class="brand-name">Lineout Wala</span>
                    <div class="doc-title-main">Ticket Report</div>
                    <div class="doc-title">Survey Ticket Status &amp; Completion</div>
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
            @if(request('status')) &nbsp; <b>Status:</b> {{ ucfirst(str_replace('_',' ',request('status'))) }} @endif
        </p>
        @endif

        @php
        $total = $tickets->count();
        $inProgress = $tickets->whereIn('status', ['in_progress', 'survey_running'])->count();
        $verification = $tickets->where('status', 'verification')->count();
        $completed = $tickets->where('status', 'completed')->count();
        $cancelled = $tickets->where('status', 'cancelled')->count();
        @endphp

        <table class="stats">
            <tr>
                <td style="border-top-color:#3d2c6b;">
                    <div class="stat-value">{{ $total }}</div>
                    <div class="stat-label">Total</div>
                </td>
                <td style="border-top-color:#1c5a9e;">
                    <div class="stat-value">{{ $inProgress }}</div>
                    <div class="stat-label">In Progress</div>
                </td>
                <td style="border-top-color:#92650a;">
                    <div class="stat-value">{{ $verification }}</div>
                    <div class="stat-label">Verification</div>
                </td>
                <td style="border-top-color:#146c48;">
                    <div class="stat-value">{{ $completed }}</div>
                    <div class="stat-label">Completed</div>
                </td>
                <td style="border-top-color:#9b1c1c;">
                    <div class="stat-value">{{ $cancelled }}</div>
                    <div class="stat-label">Cancelled</div>
                </td>
            </tr>
        </table>

        <p class="section-title">Ticket Records</p>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 13%;">Ticket</th>
                    <th style="width: 16%;">Lead</th>
                    <th style="width: 12%;">Status</th>
                    <th style="width: 13%;">Assigned To</th>
                    <th style="width: 10%;">Survey Date</th>
                    <th style="width: 10%;">Payment Mode</th>
                    <th style="width: 11%;">Final Amount</th>
                    <th style="width: 10%;">Closing</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $index => $ticket)
                <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                    <td class="idx">{{ $index + 1 }}</td>
                    <td class="ticket-number">{{ $ticket->ticket_number }}</td>
                    <td>
                        <div>{{ $ticket->lead->name ?? '-' }}</div>
                        <div class="idx">#{{ $ticket->lead->lead_number ?? '-' }}</div>
                    </td>
                    <td><span class="badge badge-{{ $ticket->status }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                    <td>{{ $ticket->assignedEmployee->name ?? '-' }}</td>
                    <td>{{ $ticket->survey_date?->format('d M Y') ?? '-' }}</td>
                    <td>{{ $ticket->closingForm ? ucfirst($ticket->closingForm->payment_mode) : '-' }}</td>
                    <td>{{ $ticket->closingForm ? '₹' . number_format($ticket->closingForm->final_amount, 2) : '-' }}</td>
                    <td>{{ $ticket->closingForm ? ucfirst($ticket->closingForm->customer_confirmation) : 'No' }}</td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="7">No tickets found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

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