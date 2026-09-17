<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        /* Table-based layout throughout — dompdf does not reliably support
           flexbox/grid, so every row here uses <table> instead. */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            /* font-family: 'Helvetica Neue', Arial, sans-serif; */
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #2d3341;
        }

        .page {
            padding: 40px 44px 34px 44px;
            position: relative;
        }

        /* ============ WATERMARK ============ */
        /* The wrapper has an explicit width/height matching the page size
           and `overflow: hidden`. This is what keeps the rotated text from
           ever affecting DomPDF's page-size calculation — a rotated
           element inside an unclipped, unsized parent can silently widen
           the whole page and push your real content off the edge. */
        .watermark-wrap {
            position: fixed;
            top: 0;
            left: 0;
            width: 210mm;
            height: 297mm;
            overflow: hidden;
            z-index: -1;
        }

        .watermark {
            position: absolute;
            top: 125mm;
            left: -20mm;
            width: 250mm;
            text-align: center;
            transform: rotate(-30deg);
            font-size: 68px;
            font-weight: 800;
            color: #c7d2fe;
            opacity: 0.35;
            text-transform: uppercase;
            letter-spacing: 4px;
        }

        /* Letterhead */
        .letterhead {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .letterhead td {
            vertical-align: bottom;
            padding-bottom: 16px;
            border-bottom: 2.5px solid #4338ca;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            background: #4338ca;
            color: #ffffff;
            text-align: center;
            font-size: 17px;
            font-weight: 700;
            line-height: 40px;
            border-radius: 6px;
            display: inline-block;
        }

        .brand-name {
            display: inline-block;
            font-size: 20px;
            font-weight: 700;
            color: #1e1b4b;
            margin-left: 12px;
            vertical-align: middle;
        }

        .logo-img {
            display: inline-block;
            vertical-align: middle;
            height: 40px;
            max-width: 140px;
            object-fit: contain;
        }

        .company-meta {
            font-size: 9.5px;
            color: #8a93a3;
            margin-top: 5px;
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
            font-size: 19px;
            font-weight: 700;
            color: #1e1b4b;
            margin-top: 3px;
        }

        .badge {
            display: inline-block;
            margin-top: 9px;
            padding: 4px 13px;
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

        /* Billing info */
        .info-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 12px 0;
            margin-bottom: 24px;
        }

        .info-card {
            width: 50%;
            vertical-align: top;
            border: 1px solid #e3e7ee;
            border-radius: 6px;
            padding: 16px 18px;
            background: #f9fafb;
        }

        .info-title {
            font-size: 9px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 9px;
        }

        .info-line {
            font-size: 11px;
            color: #374151;
            margin-bottom: 3px;
        }

        .info-line b {
            color: #111827;
        }

        /* Items table */
        .section-title {
            font-size: 9.5px;
            font-weight: 700;
            color: #1e1b4b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        table.items thead th {
            background-color: #4338ca;
            color: #fff;
            padding: 10px 14px;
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
            padding: 10px 14px;
            border-bottom: 1px solid #eef0f4;
            color: #2d3341;
        }

        table.items tbody td.text-right {
            text-align: right;
        }

        table.items tbody tr.alt td {
            background: #f8f9fb;
        }

        table.items tfoot td {
            padding: 13px 14px;
            font-weight: 700;
            font-size: 13px;
            color: #1e1b4b;
            border-top: 2px solid #4338ca;
        }

        table.items tfoot td.text-right {
            text-align: right;
        }

        /* Paid / Remaining cards */
        .summary-row {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin-bottom: 24px;
        }

        .summary-cell {
            width: 50%;
            border: 1px solid #e3e7ee;
            border-radius: 6px;
            padding: 15px 18px;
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
            font-size: 19px;
            font-weight: 700;
            margin-top: 4px;
        }

        .summary-value.pos {
            color: #146c48;
        }

        .summary-value.neg {
            color: #9b1c1c;
        }

        /* Terms */
        .terms {
            border: 1px solid #e3e7ee;
            border-radius: 6px;
            padding: 16px 18px;
            background: #f9fafb;
            margin-bottom: 32px;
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

        /* Signature */
        .signature-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 40px 0;
            margin-top: 10px;
        }

        .signature-cell {
            width: 50%;
            text-align: center;
            padding-top: 36px;
            border-top: 1px solid #cbd5e1;
            font-size: 10px;
            color: #6b7280;
        }

        /* Footer */
        .footer {
            margin-top: 28px;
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

        .footer .page-info {
            font-size: 8.5px;
            color: #b0b6c2;
            text-align: right;
        }

        @page {
            margin: 0;
            size: A4;
        }
    </style>
</head>

<body>

    <div class="watermark-wrap">
        <div class="watermark">Lineout Wala</div>
    </div>

    <div class="page">

        <table class="letterhead">
            <tr>
                <td style="width: 55%;">
                    <img src="{{ public_path('logo.png') }}" class="logo-img" alt="Logo">
                    <span class="brand-name">{{ config('app.name', 'Survey CRM') }}</span>

                    <div class="company-meta">{{ $invoice->lead->address }}</div>

                    <div class="company-meta">
                        {{ $invoice->lead->mobile_number }}
                        @if ($invoice->lead->email)
                            &middot; {{ $invoice->lead->email }}
                        @endif
                    </div>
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
                    <div class="info-title">Customer</div>
                    <div class="info-line"><b>{{ $invoice->lead->name }}</b></div>
                    <div class="info-line">Invoice Date: <b>{{ $invoice->invoice_date->format('d M Y') }}</b></div>
                    <div class="info-line">{{ $invoice->lead->mobile_number }}</div>
                </td>
                <td class="info-card">
                    <div class="info-title">Ticket</div>
                    <div class="info-line"><b>{{ $invoice->ticket->ticket_number }}</b></div>
                    <div class="info-line">Survey Date:
                        <b>{{ $invoice->ticket->survey_date?->format('d M Y') ?: 'N/A' }}</b>
                    </div>
                    <div class="info-line">Supervisor: {{ $invoice->ticket->assignedEmployee->name ?? 'N/A' }}</div>
                </td>
            </tr>
        </table>

        <p class="section-title">Invoice Items</p>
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
                <tr class="alt">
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
            </tr>
        </table>

        <div class="terms">
            <div class="terms-title">Terms &amp; Conditions</div>
            <div class="terms-text">Payment is due within 15 days of invoice date. Please remit payment to the branch
                account details shared separately. Late payments may attract additional charges.</div>
        </div>

        <table class="signature-table">
            <tr>
                <td class="signature-cell">Authorized Signature</td>
                <td class="signature-cell">For {{ config('app.name', 'Survey CRM') }}</td>
            </tr>
        </table>

        <div class="footer">
            <table>
                <tr>
                    <td class="disclaimer">This is a system-generated invoice.</td>
                    <td class="page-info">{{ $invoice->invoice_number }} &middot;
                        {{ $invoice->invoice_date->format('d M Y') }}</td>
                </tr>
            </table>
        </div>

    </div>
</body>

</html>
