<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Collection Report</title>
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
            border-bottom: 2.5px solid #0f5132;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            background: #0f5132;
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
            color: #0f5132;
            margin-left: 10px;
            vertical-align: top;
            line-height: 34px;
        }

        .doc-title-main {
            font-size: 15px;
            font-weight: 700;
            color: #0f5132;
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
            color: #0f5132;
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
            color: #0f5132;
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
            background-color: #0f5132;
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

        .amount {
            font-weight: 700;
            color: #0f5132;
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
            background: #f0f1f4;
            color: #4a5468;
            border-color: #d3d8e0;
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
            color: #0f5132;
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
                    <span class="brand-mark">CR</span>
                    <span class="brand-name">Lineout Wala</span>
                    <div class="doc-title-main">Collection Report</div>
                    <div class="doc-title">Payment Collections Summary</div>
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

        @php
        $total = $collections->count();
        $totalAmount = $collections->sum('amount');
        $latest = $collections->first()?->payment_date?->format('d M Y') ?? '-';
        @endphp

        <table class="stats">
            <tr>
                <td style="border-top-color:#0f5132; width:33%;">
                    <div class="stat-value">₹{{ number_format($totalAmount, 2) }}</div>
                    <div class="stat-label">Total Collected</div>
                </td>
                <td style="border-top-color:#16324f; width:33%;">
                    <div class="stat-value">{{ $total }}</div>
                    <div class="stat-label">Total Entries</div>
                </td>
                <td style="border-top-color:#c7cdd8; width:34%;">
                    <div class="stat-value" style="font-size:15px;">{{ $latest }}</div>
                    <div class="stat-label">Latest Collection</div>
                </td>
            </tr>
        </table>

        <p class="section-title">Collection Records</p>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 27%;">Lead</th>
                    <th style="width: 15%;">Amount</th>
                    <th style="width: 20%;">Payment Method</th>
                    <th style="width: 18%;">Collected By</th>
                    <th style="width: 15%;">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($collections as $index => $collection)
                <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>
                        <div class="lead-name">{{ $collection->account->lead->name ?? '-' }}</div>
                        <div class="lead-number">#{{ $collection->account->lead->lead_number ?? '-' }}</div>
                    </td>
                    <td class="amount">₹{{ number_format($collection->amount, 2) }}</td>
                    <td><span class="badge">{{ ucfirst(str_replace('_', ' ', $collection->payment_method)) }}</span></td>
                    <td>{{ $collection->collectedBy?->name ?? '-' }}</td>
                    <td>{{ $collection->payment_date->format('d M Y') }}</td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="6">No collections found.</td>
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