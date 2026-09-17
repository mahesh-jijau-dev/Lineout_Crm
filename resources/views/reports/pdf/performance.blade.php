<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Performance Report - {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</title>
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
            border-bottom: 2.5px solid #8a4a06;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            background: #8a4a06;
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
            color: #8a4a06;
            margin-left: 10px;
            vertical-align: top;
            line-height: 34px;
        }

        .doc-title-main {
            font-size: 15px;
            font-weight: 700;
            color: #8a4a06;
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

        .period-badge {
            display: inline-block;
            margin: 4px 0 16px 0;
            padding: 5px 12px;
            background: #fdf3dd;
            color: #8a4a06;
            border: 1px solid #f0d488;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 700;
        }

        .section-title {
            font-size: 9.5px;
            font-weight: 700;
            color: #8a4a06;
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
            background-color: #8a4a06;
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
            vertical-align: middle;
        }

        table.data tbody tr.alt td {
            background-color: #f8f9fb;
        }

        .rank-badge {
            display: inline-block;
            width: 22px;
            height: 22px;
            line-height: 22px;
            text-align: center;
            border-radius: 11px;
            font-weight: 700;
            font-size: 10px;
        }

        .rank-1 {
            background: #f5c518;
            color: #4a3800;
        }

        .rank-2 {
            background: #c9ced9;
            color: #2d3341;
        }

        .rank-3 {
            background: #d98a4a;
            color: #ffffff;
        }

        .rank-other {
            background: #eef0f4;
            color: #6b7280;
        }

        .emp-name {
            font-weight: 700;
            color: #16324f;
        }

        .emp-desig {
            font-size: 9px;
            color: #9199a8;
        }

        .amount {
            font-weight: 700;
            color: #2d3341;
        }

        .amount-pos {
            font-weight: 700;
            color: #146c48;
        }

        .pct-bar-track {
            width: 100px;
            height: 6px;
            background: #eef0f4;
            border-radius: 3px;
        }

        .pct-bar-fill {
            height: 6px;
            border-radius: 3px;
            background: #1c5a9e;
        }

        .pct-bar-fill.full {
            background: #146c48;
        }

        .pct-text {
            font-size: 9px;
            color: #9199a8;
            margin-top: 2px;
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
            color: #8a4a06;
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
                    <span class="brand-mark">PR</span>
                    <span class="brand-name">Lineout Wala</span>
                    <div class="doc-title-main">Employee Performance Report</div>
                    <div class="doc-title">Targets, Achievements &amp; Incentives</div>
                </td>
                <td style="width: 40%;" class="meta-right">
                    Generated On<br>
                    <span class="meta-value">{{ now()->format('d M Y, h:i A') }}</span><br>
                    Prepared By<br>
                    <span class="meta-value">{{ auth()->user()->name ?? 'System' }}</span>
                </td>
            </tr>
        </table>

        <span class="period-badge">Report Period: {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</span>

        <p class="section-title">Employee Ranking</p>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 6%;">Rank</th>
                    <th style="width: 20%;">Employee</th>
                    <th style="width: 14%;">Designation</th>
                    <th style="width: 12%;">Tickets</th>
                    <th style="width: 14%;">Target</th>
                    <th style="width: 20%;">Achievement</th>
                    <th style="width: 14%;">Incentive</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $index => $employee)
                @php
                $currentTarget = $employee->targets()->where('year', $year)->where('month', $month)->first();
                $currentIncentive = $employee->incentives()->where('year', $year)->where('month', $month)->first();
                $achievementPercent = $currentTarget ? min(100, $currentTarget->achievement_percentage) : 0;
                $rankClass = $index === 0 ? 'rank-1' : ($index === 1 ? 'rank-2' : ($index === 2 ? 'rank-3' : 'rank-other'));
                @endphp
                <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                    <td><span class="rank-badge {{ $rankClass }}">{{ $index + 1 }}</span></td>
                    <td>
                        <div class="emp-name">{{ $employee->name }}</div>
                    </td>
                    <td class="emp-desig">{{ $employee->designation }}</td>
                    <td>{{ $employee->assignedTickets()->where('status', 'completed')->count() }}</td>
                    <td class="amount">₹{{ number_format($currentTarget?->target_amount ?? 0, 2) }}</td>
                    <td>
                        <div class="pct-bar-track">
                            <div class="pct-bar-fill {{ $achievementPercent >= 100 ? 'full' : '' }}" style="width: {{ $achievementPercent }}%;"></div>
                        </div>
                        <div class="pct-text">₹{{ number_format($currentTarget?->achievement_amount ?? 0, 2) }} &middot; {{ $achievementPercent }}%</div>
                    </td>
                    <td class="amount-pos">₹{{ number_format($currentIncentive?->incentive_amount ?? 0, 2) }}</td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="7">No employees found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <table>
                <tr>
                    <td class="disclaimer">This is a system-generated report. Do not alter.</td>
                    <td class="total-count">Total Employees: {{ $employees->count() }}</td>
                </tr>
            </table>
        </div>

    </div>
</body>

</html>