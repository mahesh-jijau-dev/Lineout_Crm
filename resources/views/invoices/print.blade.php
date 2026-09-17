<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invoice->invoice_number }} - Invoice</title>
    <style>
        /* Table-based, dompdf/print-safe layout — no flexbox/grid */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 11px;
            color: #2d3341;
            background: #f4f5f7;
        }

        .page {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 44px 34px 44px;
            background: #ffffff;
        }

        .letterhead {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        .letterhead td {
            vertical-align: bottom;
            padding-bottom: 16px;
            border-bottom: 2.5px solid #4338ca;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            background: #4338ca;
            color: #fff;
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            line-height: 38px;
            border-radius: 6px;
            display: inline-block;
        }

        .brand-name {
            display: inline-block;
            font-size: 19px;
            font-weight: 700;
            color: #1e1b4b;
            margin-left: 12px;
            vertical-align: top;
            line-height: 38px;
        }

        .company-meta {
            font-size: 9.5px;
            color: #8a93a3;
            margin-top: 4px;
        }

        .meta-right {
            text-align: right;
        }

        .inv-label {
            font-size: 9px;
            font-weight: 700;
            color: #8a93a3;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .inv-number {
            font-size: 18px;
            font-weight: 700;
            color: #1e1b4b;
            margin-top: 3px;
        }

        .badge {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 12px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .badge-paid {
            background: #e2f6ec;
            color: #146c48;
            border: 1px solid #9adcbb;
        }

        .badge-partial {
            background: #fdf3dd;
            color: #92650a;
            border: 1px solid #f0d488;
        }

        .badge-unpaid {
            background: #fbe6e6;
            color: #9b1c1c;
            border: 1px solid #eeadad;
        }

        .info-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 12px 0;
            margin-bottom: 22px;
        }

        .info-card {
            width: 50%;
            vertical-align: top;
            border: 1px solid #e3e7ee;
            border-radius: 6px;
            padding: 16px;
            background: #f9fafb;
        }

        .info-title {
            font-size: 9px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        .info-line {
            font-size: 11px;
            color: #374151;
            margin-bottom: 3px;
        }

        .info-line b {
            color: #111827;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        table.items thead th {
            background-color: #4338ca;
            color: #fff;
            padding: 10px 12px;
            text-align: left;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        table.items thead th.text-right {
            text-align: right;
        }

        table.items tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #eef0f4;
            color: #2d3341;
        }

        table.items tbody td.text-right {
            text-align: right;
        }

        table.items tfoot td {
            padding: 12px;
            font-weight: 700;
            font-size: 13px;
            color: #1e1b4b;
            border-top: 2px solid #4338ca;
        }

        table.items tfoot td.text-right {
            text-align: right;
        }

        .summary-row {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin-bottom: 22px;
        }

        .summary-cell {
            width: 33.33%;
            border: 1px solid #e3e7ee;
            border-radius: 6px;
            padding: 14px;
            text-align: center;
            background: #f9fafb;
        }

        .summary-label {
            font-size: 9px;
            font-weight: 700;
            color: #9199a8;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 700;
            color: #1e1b4b;
            margin-top: 4px;
        }

        .summary-value.pos {
            color: #146c48;
        }

        .summary-value.neg {
            color: #9b1c1c;
        }

        .terms {
            border: 1px solid #e3e7ee;
            border-radius: 6px;
            padding: 16px;
            background: #f9fafb;
            margin-bottom: 30px;
        }

        .terms-title {
            font-size: 11px;
            font-weight: 700;
            color: #1e1b4b;
            margin-bottom: 6px;
        }

        .terms-text {
            font-size: 10px;
            color: #6b7280;
            line-height: 1.6;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        .signature-cell {
            width: 50%;
            text-align: center;
            padding-top: 40px;
            border-top: 1px solid #cbd5e1;
            font-size: 10px;
            color: #6b7280;
        }

        @media print {
            body {
                background: #ffffff;
            }

            .page {
                box-shadow: none;
                margin: 0;
                padding: 20px 24px;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="page">

        <table class="letterhead">
            <tr>
                <td style="width: 55%;">
                    <img src="{{ asset('logo.png') }}" alt="{{ config('app.name', 'Survey CRM') }}"
                        style="height: 55px; width: auto; vertical-align: middle; margin-right: 12px;">

                    <span class="brand-name">{{ config('app.name', 'Survey CRM') }}</span>

                    <div class="company-meta">{{ $invoice->lead->address }}</div>
                    <div class="company-meta">{{ $invoice->lead->mobile_number }}</div>
                </td>
                <td style="width: 45%;" class="meta-right">
                    <div class="inv-label">Invoice</div>
                    <div class="inv-number">{{ $invoice->invoice_number }}</div>
                    <span class="badge badge-{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span>
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td class="info-card">
                    <div class="info-title">Bill To</div>
                    <div class="info-line"><b>{{ $invoice->lead->name }}</b></div>
                    <div class="info-line">{{ $invoice->lead->email }}</div>
                    <div class="info-line">{{ $invoice->lead->mobile_number }}</div>
                    <div class="info-line">{{ $invoice->lead->address }}</div>
                </td>
                <td class="info-card">
                    <div class="info-title">Invoice Info</div>
                    <div class="info-line">Date: <b>{{ $invoice->invoice_date->format('d M Y') }}</b></div>
                    <div class="info-line">Ticket: <b>{{ $invoice->ticket->ticket_number }}</b></div>
                    <div class="info-line">Survey Date:
                        <b>{{ $invoice->ticket->survey_date?->format('d M Y') ?? 'N/A' }}</b>
                    </div>
                    <div class="info-line">Supervisor: <b>{{ $invoice->ticket->assignedEmployee->name ?? 'N/A' }}</b>
                    </div>
                </td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th style="width: 70%;">Description</th>
                    <th style="width: 30%;" class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Survey Services</td>
                    <td class="text-right">₹{{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td>GST ({{ number_format($invoice->gst_percentage, 2) }}%)</td>
                    <td class="text-right">₹{{ number_format($invoice->gst_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Discount</td>
                    <td class="text-right">&minus; ₹{{ number_format($invoice->discount, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td>Total</td>
                    <td class="text-right">₹{{ number_format($invoice->total_amount, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <table class="summary-row">
            <tr>
                <td class="summary-cell">
                    <div class="summary-label">Paid</div>
                    <div class="summary-value pos">₹{{ number_format($invoice->paid_amount, 2) }}</div>
                </td>
                <td class="summary-cell">
                    <div class="summary-label">Remaining</div>
                    <div class="summary-value neg">₹{{ number_format($invoice->remaining_amount, 2) }}</div>
                </td>
                <td class="summary-cell">
                    <div class="summary-label">Scan to Pay</div>
                    <div class="summary-value" style="font-size: 10px; font-weight: 600; color: #9199a8;">[QR
                        Placeholder]</div>
                </td>
            </tr>
        </table>

        <div class="terms">
            <div class="terms-title">Terms &amp; Conditions</div>
            <div class="terms-text">Payment is due within 15 days of invoice date. Please remit funds as per the branch
                banking details. Late payments may attract penalties as per company policy.</div>
        </div>

        <table class="signature-table">
            <tr>
                <td class="signature-cell">Authorized Signature</td>
                <td class="signature-cell">For {{ config('app.name', 'Survey CRM') }}</td>
            </tr>
        </table>

    </div>
</body>

</html>
