<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ticket {{ $ticket->ticket_number }} Closing Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Single source of truth for page size + margin. Nothing else in this
           file adds extra padding around the page, to avoid the layout
           silently growing past A4 width. */
        @page {
            size: A4 portrait;
            margin: 16mm 15mm;
        }

        /* NOTE: no html/body width rule here on purpose. Setting width:100%
           on html/body made DomPDF treat the FULL paper width (margin
           included) as 100%, which pushed the right-hand column past the
           page's right margin and right up to the paper edge. Without this
           rule, DomPDF correctly sizes content to the printable area
           defined by @page margin above. */
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #334155;
            line-height: 1.45;
            padding: 30px;
        }

        /* ============ HEADER ============ */
        /* No nested tables here — the icon + brand name sit side by side
           using inline-block, which cannot expand a column the way a
           nested table with no declared width can. */
        .header-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 14px;
            margin-bottom: 12px;
        }

        .header-table td {
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .col-left {
            width: 60%;
        }

        .col-right {
            width: 40%;
        }

        .col-right-pad {
            padding-right: 2mm;
        }

        .logo-mark {
            display: inline-block;
            width: 38px;
            height: 38px;
            background: #1e293b;
            color: #ffffff;
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            line-height: 38px;
            border-radius: 6px;
            vertical-align: middle;
        }

        .logo-text {
            display: inline-block;
            vertical-align: middle;
            margin-left: 10px;
        }

        .brand-name {
            font-size: 17px;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.2;
        }

        .brand-tagline {
            font-size: 8px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .title {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 12px;
        }

        .subtitle {
            font-size: 9px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 3px;
        }

        .status-pill {
            display: inline-block;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #1e293b;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 3px 10px;
            border-radius: 10px;
            margin-top: 8px;
        }

        .meta {
            text-align: right;
            font-size: 9px;
            color: #64748b;
            line-height: 1.7;
        }

        .meta strong {
            color: #0f172a;
        }

        /* ============ SECTIONS ============ */
        .section {
            margin-top: 18px;
        }

        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-left: 3px solid #1e293b;
            padding-left: 8px;
            margin-bottom: 9px;
        }

        .info-grid {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .info-grid td {
            vertical-align: top;
            padding: 0;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            width: 33.33%;
        }

        .cell-pad {
            padding: 9px 10px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .info-label {
            display: block;
            font-size: 8.5px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            word-wrap: break-word;
        }

        .data-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .data-table th {
            background: #1e293b;
            color: #ffffff;
            font-size: 9px;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            padding: 0;
            border: 1px solid #1e293b;
            width: 33.33%;
        }

        .data-table th .cell-pad {
            display: block;
            padding: 8px 12px;
        }

        .data-table td {
            font-size: 10px;
            color: #334155;
            padding: 0;
            border: 1px solid #e2e8f0;
        }

        .data-table td .cell-pad {
            display: block;
            padding: 8px 12px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .data-table tr.alt td {
            background: #f8fafc;
        }

        .note-box {
            border: 1px solid #e2e8f0;
            border-left: 3px solid #1e293b;
            border-radius: 4px;
            background: #f8fafc;
            padding: 11px 13px;
        }

        .note-box.spaced {
            margin-top: 9px;
        }

        .note-title {
            font-size: 9px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 5px;
        }

        .note-body {
            font-size: 10px;
            color: #334155;
            line-height: 1.6;
            word-wrap: break-word;
        }

        .footer {
            margin-top: 22px;
            border-top: 1px solid #e2e8f0;
            padding-top: 9px;
            font-size: 9px;
            color: #64748b;
        }

        .footer .line {
            margin-top: 3px;
        }
    </style>
</head>

<body>

    <table class="header-table">
        <tr>
            <td class="col-left">
                <img src="{{ asset('logo.png') }}" height="40px" alt="LW">
                <span class="logo-text">
                    <div class="brand-name">Lineout Wala</div>
                    <div class="brand-tagline">Site Survey &amp; Construction</div>
                </span>
                <div class="title">Ticket Closing Form</div>
                <div class="subtitle">Ticket {{ $ticket->ticket_number }}</div>
                <div class="status-pill">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</div>
            </td>
            <td class="col-right meta">
                <div class="col-right-pad">
                    Generated On<br>
                    <strong>{{ now()->format('d M Y, h:i A') }}</strong><br>
                    Ticket Lead<br>
                    <strong>{{ $ticket->lead->name ?? 'N/A' }}</strong><br>
                    Assigned To<br>
                    <strong>{{ $ticket->assignedEmployee->name ?? 'N/A' }}</strong>
                </div>
            </td>
        </tr>
    </table>

    <div class="section">
        <div class="section-title">Closing Summary</div>
        <table class="info-grid">
            <tr>
                <td>
                    <div class="cell-pad">
                        <span class="info-label">Client</span>
                        <div class="info-value">{{ $ticket->closingForm->client_name }}</div>
                    </div>
                </td>
                <td>
                    <div class="cell-pad">
                        <span class="info-label">Completion Date</span>
                        <div class="info-value">{{ $ticket->closingForm->survey_completion_date->format('d M Y') }}
                        </div>
                    </div>
                </td>
                <td>
                    <div class="cell-pad">
                        <span class="info-label">Payment Mode</span>
                        <div class="info-value">{{ ucfirst($ticket->closingForm->payment_mode) }}</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="cell-pad">
                        <span class="info-label">Supervisor</span>
                        <div class="info-value">
                            {{ $ticket->closingForm->supervisor?->name ?? ($ticket->assignedEmployee->name ?? '-') }}
                        </div>
                    </div>
                </td>
                <td>
                    <div class="cell-pad">
                        <span class="info-label">Assistant</span>
                        <div class="info-value">{{ $ticket->closingForm->assistant?->name ?? '-' }}</div>
                    </div>
                </td>
                <td>
                    <div class="cell-pad">
                        <span class="info-label">Vehicle</span>
                        <div class="info-value">{{ $ticket->closingForm->vehicle_name ?: '-' }}</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Financials</div>
        <table class="info-grid">
            <tr>
                <td>
                    <div class="cell-pad">
                        <span class="info-label">Final Amount</span>
                        <div class="info-value">₹{{ number_format($ticket->closingForm->final_amount, 2) }}</div>
                    </div>
                </td>
                <td>
                    <div class="cell-pad">
                        <span class="info-label">Cash Amount</span>
                        <div class="info-value">₹{{ number_format($ticket->closingForm->cash_amount ?? 0, 2) }}</div>
                    </div>
                </td>
                <td>
                    <div class="cell-pad">
                        <span class="info-label">Online Amount</span>
                        <div class="info-value">₹{{ number_format($ticket->closingForm->online_amount ?? 0, 2) }}</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <div class="cell-pad">
                        <span class="info-label">Customer Confirmation</span>
                        <div class="info-value">{{ ucfirst($ticket->closingForm->customer_confirmation) }}</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Structural Milestones</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>
                        <div class="cell-pad">Milestone</div>
                    </th>
                    <th>
                        <div class="cell-pad">Columns</div>
                    </th>
                    <th>
                        <div class="cell-pad">Notes</div>
                    </th>
                </tr>
            </thead>
            <tbody>
                @php
                    $milestones = [
                        'excavation' => 'Excavation Points',
                        'pcc' => 'PCC Points',
                        'footing' => 'Footing Points',
                        'plinth' => 'Plinth Points',
                        'floors' => 'Floors',
                    ];
                @endphp
                @foreach ($milestones as $key => $label)
                    <tr class="{{ $loop->even ? 'alt' : '' }}">
                        <td>
                            <div class="cell-pad">{{ $label }}</div>
                        </td>
                        <td>
                            <div class="cell-pad">{{ $ticket->closingForm->{$key . '_columns'} ?: '-' }}</div>
                        </td>
                        <td>
                            <div class="cell-pad">{{ $ticket->closingForm->{$key . '_notes'} ?: '-' }}</div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Comments &amp; Upload</div>
        <div class="note-box">
            <div class="note-title">Closing Remarks</div>
            <div class="note-body">{{ $ticket->closingForm->closing_remarks ?: 'No remarks provided.' }}</div>
        </div>
        <div class="note-box spaced">
            <div class="note-title">Architectural Design File</div>
            <div class="note-body">
                {{ $ticket->closingForm->architect_design_path ? basename($ticket->closingForm->architect_design_path) : 'No uploaded file' }}
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="line">Ticket: {{ $ticket->ticket_number }} | Lead: {{ $ticket->lead->name ?? 'N/A' }}</div>
        <div class="line">Generated by {{ auth()->user()->name ?? 'System' }} on
            {{ now()->format('d M Y, h:i A') }}</div>
    </div>

</body>

</html>
