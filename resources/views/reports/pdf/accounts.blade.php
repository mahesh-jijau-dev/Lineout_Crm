<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Accounts Report</title>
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
            border-bottom: 2.5px solid #16324f;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            background: #16324f;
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
            color: #16324f;
            margin-left: 10px;
            vertical-align: top;
            line-height: 34px;
        }

        .doc-title-main {
            font-size: 15px;
            font-weight: 700;
            color: #16324f;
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
            color: #16324f;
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
            background-color: #16324f;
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

        .lead-name {
            font-weight: 700;
            color: #16324f;
        }

        .lead-number {
            font-size: 9px;
            color: #9199a8;
        }

        .amount-paid {
            font-weight: 700;
            color: #146c48;
        }

        .amount-remaining {
            font-weight: 700;
            color: #9b1c1c;
        }

        .amount {
            font-weight: 700;
            color: #16324f;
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

        .badge-pending {
            background: #f0f1f4;
            color: #4a5468;
            border-color: #d3d8e0;
        }

        .badge-partial {
            background: #fdf3dd;
            color: #92650a;
            border-color: #f0d488;
        }

        .badge-paid {
            background: #e3f0fd;
            color: #1c5a9e;
            border-color: #b7d8f5;
        }

        .badge-completed {
            background: #e2f6ec;
            color: #146c48;
            border-color: #9adcbb;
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

        <table class="letterhead">
            <tr>
                <td style="width: 60%;">
                    <span class="brand-mark">AR</span>
                    <span class="brand-name">Lineout Wala</span>
                    <div class="doc-title-main">Accounts Report</div>
                    <div class="doc-title">Lead-wise Financial Summary</div>
                </td>
                <td style="width: 40%;" class="meta-right">
                    Generated On<br>
                    <span class="meta-value">{{ now()->format('d M Y, h:i A') }}</span><br>
                    Prepared By<br>
                    <span class="meta-value">{{ auth()->user()->name ?? 'System' }}</span>
                </td>
            </tr>
        </table>

        @if(request('payment_status'))
        <p class="filters-note">
            Filters applied: <b>Payment Status:</b> {{ ucfirst(request('payment_status')) }}
        </p>
        @endif

        @php
        $total = $accounts->count();
        $totalSurvey = $accounts->sum('survey_amount');
        $totalPaid = $accounts->sum('paid_amount');
        $totalRemaining = $accounts->sum('remaining_amount');
        @endphp

        <table class="stats">
            <tr>
                <td style="border-top-color:#16324f;">
                    <div class="stat-value">{{ $total }}</div>
                    <div class="stat-label">Accounts</div>
                </td>
                <td style="border-top-color:#4a5468;">
                    <div class="stat-value" style="font-size:15px;">₹{{ number_format($totalSurvey, 2) }}</div>
                    <div class="stat-label">Survey Amount</div>
                </td>
                <td style="border-top-color:#146c48;">
                    <div class="stat-value" style="font-size:15px;">₹{{ number_format($totalPaid, 2) }}</div>
                    <div class="stat-label">Paid</div>
                </td>
                <td style="border-top-color:#9b1c1c;">
                    <div class="stat-value" style="font-size:15px;">₹{{ number_format($totalRemaining, 2) }}</div>
                    <div class="stat-label">Remaining</div>
                </td>
            </tr>
        </table>

        <p class="section-title">Account Records</p>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 27%;">Lead</th>
                    <th style="width: 18%;">Survey Amount</th>
                    <th style="width: 16%;">Paid</th>
                    <th style="width: 16%;">Remaining</th>
                    <th style="width: 18%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $index => $account)
                <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>
                        <div class="lead-name">{{ $account->lead->name ?? '-' }}</div>
                        <div class="lead-number">#{{ $account->lead->lead_number ?? '-' }}</div>
                    </td>
                    <td class="amount">₹{{ number_format($account->survey_amount, 2) }}</td>
                    <td class="amount-paid">₹{{ number_format($account->paid_amount, 2) }}</td>
                    <td class="amount-remaining">₹{{ number_format($account->remaining_amount, 2) }}</td>
                    <td><span class="badge badge-{{ $account->payment_status }}">{{ ucfirst($account->payment_status) }}</span></td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="6">No accounts found.</td>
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