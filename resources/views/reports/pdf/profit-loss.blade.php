<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Profit &amp; Loss Report</title>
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
            border-bottom: 2.5px solid #0f4c4c;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            background: #0f4c4c;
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
            color: #0f4c4c;
            margin-left: 10px;
            vertical-align: top;
            line-height: 34px;
        }

        .doc-title-main {
            font-size: 15px;
            font-weight: 700;
            color: #0f4c4c;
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

        .filters-note {
            font-size: 9px;
            color: #9199a8;
            margin-bottom: 14px;
        }

        .filters-note b {
            color: #4a5468;
        }

        .summary {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 20px 0 24px 0;
        }

        .summary td {
            border-radius: 4px;
            padding: 16px 18px;
            width: 33.33%;
        }

        .summary .revenue {
            background: #e2f6ec;
            border: 1px solid #9adcbb;
        }

        .summary .expense {
            background: #fbe6e6;
            border: 1px solid #eeadad;
        }

        .summary .profit-pos {
            background: #e3f0fd;
            border: 1px solid #b7d8f5;
        }

        .summary .profit-neg {
            background: #fbe6e6;
            border: 1px solid #eeadad;
        }

        .summary-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .summary-value {
            font-size: 20px;
            font-weight: 700;
            margin-top: 4px;
        }

        .revenue .summary-label,
        .revenue .summary-value {
            color: #146c48;
        }

        .expense .summary-label,
        .expense .summary-value {
            color: #9b1c1c;
        }

        .profit-pos .summary-label,
        .profit-pos .summary-value {
            color: #1c5a9e;
        }

        .profit-neg .summary-label,
        .profit-neg .summary-value {
            color: #9b1c1c;
        }

        .section-title {
            font-size: 9.5px;
            font-weight: 700;
            color: #0f4c4c;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e3e7ee;
            margin-bottom: 10px;
            margin-top: 6px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        table.data thead th {
            background-color: #0f4c4c;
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

        .amount-pos {
            font-weight: 700;
            color: #146c48;
        }

        .amount-neg {
            font-weight: 700;
            color: #9b1c1c;
        }

        .idx {
            color: #b0b6c2;
            font-size: 9.5px;
        }

        .empty-row td {
            text-align: center;
            padding: 30px 12px;
            color: #9199a8;
            font-style: italic;
            border-bottom: none;
        }

        .footer {
            margin-top: 8px;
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
            color: #0f4c4c;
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
                    <span class="brand-mark">PL</span>
                    <span class="brand-name">Lineout Wala</span>
                    <div class="doc-title-main">Profit &amp; Loss Report</div>
                    <div class="doc-title">Revenue, Expenses &amp; Net Profit Analysis</div>
                </td>
                <td style="width: 40%;" class="meta-right">
                    Generated On<br>
                    <span class="meta-value">{{ now()->format('d M Y, h:i A') }}</span><br>
                    Prepared By<br>
                    <span class="meta-value">{{ auth()->user()->name ?? 'System' }}</span>
                </td>
            </tr>
        </table>

        @if(request('from_date') || request('to_date'))
        <p class="filters-note">
            Filters applied:
            @if(request('from_date')) <b>From:</b> {{ request('from_date') }} @endif
            @if(request('to_date')) &nbsp; <b>To:</b> {{ request('to_date') }} @endif
        </p>
        @endif

        <table class="summary">
            <tr>
                <td class="revenue">
                    <div class="summary-label">Total Revenue</div>
                    <div class="summary-value">₹{{ number_format($totalRevenue, 2) }}</div>
                </td>
                <td class="expense">
                    <div class="summary-label">Total Expenses</div>
                    <div class="summary-value">₹{{ number_format($totalExpenses, 2) }}</div>
                </td>
                <td class="{{ $netProfit >= 0 ? 'profit-pos' : 'profit-neg' }}">
                    <div class="summary-label">Net Profit / Loss</div>
                    <div class="summary-value">₹{{ number_format($netProfit, 2) }}</div>
                </td>
            </tr>
        </table>

        <p class="section-title">Collections</p>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 50%;">Lead</th>
                    <th style="width: 15%;">Method</th>
                    <th style="width: 15%;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($collections as $index => $collection)
                <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>{{ $collection->payment_date->format('d M Y') }}</td>
                    <td>{{ $collection->account->lead->lead_number ?? '-' }} &ndash; {{ $collection->account->lead->name ?? '-' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $collection->payment_method)) }}</td>
                    <td class="amount-pos">₹{{ number_format($collection->amount, 2) }}</td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="5">No collections found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <p class="section-title">Expenses</p>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 20%;">Type</th>
                    <th style="width: 45%;">Notes</th>
                    <th style="width: 15%;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $index => $expense)
                <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>{{ $expense->date->format('d M Y') }}</td>
                    <td>{{ ucfirst($expense->type) }}</td>
                    <td>{{ $expense->notes ?? '-' }}</td>
                    <td class="amount-neg">₹{{ number_format($expense->amount, 2) }}</td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="5">No expenses found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <table>
                <tr>
                    <td class="disclaimer">This is a system-generated report. Do not alter.</td>
                    <td class="total-count">Net: ₹{{ number_format($netProfit, 2) }}</td>
                </tr>
            </table>
        </div>

    </div>
</body>

</html>