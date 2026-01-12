<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        @page { margin: 0px; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Header Section */
        .header-bg {
            background-color: #1a202c; /* Corporate Dark Blue */
            color: #fff;
            padding: 40px;
            overflow: hidden; /* Clears floats */
        }

        .company-info { float: left; width: 50%; }
        .company-info h1 { margin: 0; font-size: 24px; font-weight: bold; }

        .invoice-title { float: right; width: 40%; text-align: right; }
        .invoice-title h2 { margin: 0; font-size: 32px; font-weight: lighter; letter-spacing: 2px; }
        .invoice-status {
            background: #48bb78; /* Green */
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
            margin-top: 10px;
        }
        .status-unpaid { background: #e53e3e; } /* Red */

        /* Details Section */
        .details-container { padding: 40px; }
        .row { width: 100%; overflow: hidden; margin-bottom: 30px; }
        .col-left { float: left; width: 50%; }
        .col-right { float: right; width: 40%; text-align: right; }

        .bill-to h3 { color: #718096; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .bill-to p { margin: 0; font-weight: bold; font-size: 16px; }
        .bill-to .address { font-weight: normal; font-size: 14px; color: #4a5568; margin-top: 5px; }

        .meta-table { float: right; border-collapse: collapse; }
        .meta-table td { padding: 5px 0 5px 20px; text-align: right; }
        .meta-label { color: #718096; }
        .meta-value { font-weight: bold; }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            margin-bottom: 30px;
        }
        .items-table th {
            background: #f7fafc;
            border-bottom: 2px solid #edf2f7;
            text-align: left;
            padding: 12px;
            color: #4a5568;
            font-size: 12px;
            text-transform: uppercase;
        }
        .items-table td {
            border-bottom: 1px solid #edf2f7;
            padding: 12px;
        }
        .text-right { text-align: right; }

        /* Totals */
        .totals-container { float: right; width: 40%; }
        .totals-row { display: block; width: 100%; margin-bottom: 8px; overflow: hidden; }
        .totals-label { float: left; color: #718096; }
        .totals-value { float: right; font-weight: bold; }
        .grand-total {
            font-size: 20px;
            color: #2d3748;
            border-top: 2px solid #2d3748;
            padding-top: 10px;
            margin-top: 10px;
        }

        /* Footer */
        .notes {
            clear: both;
            margin-top: 60px;
            padding: 20px;
            background: #f7fafc;
            border-left: 4px solid #cbd5e0;
            color: #4a5568;
            font-size: 13px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 12px;
            color: #a0aec0;
            padding: 20px;
            border-top: 1px solid #edf2f7;
        }
    </style>
</head>
<body>

    <div class="header-bg">
        <div class="company-info">
            @if($invoice->business->logo_path)
                <img src="{{ public_path('storage/' . $invoice->business->logo_path) }}" style="height: 50px; margin-bottom: 10px;">
            @endif
            <h1>{{ $invoice->business->name }}</h1>
            <div style="font-size: 12px; opacity: 0.8; margin-top: 5px;">
                {{ $invoice->business->email }}<br>
                {{ $invoice->business->phone }}
            </div>
        </div>
        <div class="invoice-title">
            <h2>INVOICE</h2>
            <div class="invoice-status {{ $invoice->status == 'paid' ? '' : 'status-unpaid' }}">
                {{ strtoupper($invoice->status) }}
            </div>
        </div>
    </div>

    <div class="details-container">
        <div class="row">
            <div class="col-left bill-to">
                <h3>Bill To:</h3>
                <p>{{ $invoice->customer->name }}</p>
                <div class="address">
                    {!! nl2br(e($invoice->customer->address)) !!}<br>
                    {{ $invoice->customer->email }}
                </div>
            </div>
            <div class="col-right">
                <table class="meta-table">
                    <tr>
                        <td class="meta-label">Invoice Number:</td>
                        <td class="meta-value">#{{ $invoice->invoice_number }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Date Issued:</td>
                        <td class="meta-value">{{ $invoice->created_at->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Due Date:</td>
                        <td class="meta-value">{{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%">Description</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->price, 2) }}</td>
                    <td class="text-right">{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row">
            <div class="col-left"></div>
            <div class="col-right totals-container">
                <div class="totals-row">
                    <span class="totals-label">Subtotal</span>
                    <span class="totals-value">{{ number_format($invoice->subtotal, 2) }}</span>
                </div>

                @foreach($invoice->extras as $extra)
                <div class="totals-row">
                    <span class="totals-label">{{ $extra->name }} ({{ $extra->type == 'percent' ? $extra->value.'%' : 'Flat' }})</span>
                    <span class="totals-value">{{ number_format($extra->amount, 2) }}</span>
                </div>
                @endforeach

                <div class="totals-row grand-total">
                    <span class="totals-label">Total Due</span>
                    <span class="totals-value">{{ $invoice->business->currency }} {{ number_format($invoice->total, 2) }}</span>
                </div>
            </div>
        </div>

        @if($invoice->notes)
        <div class="notes">
            <strong>Comments / Notes:</strong><br>
            {{ $invoice->notes }}
        </div>
        @endif
    </div>

    <div class="footer">
        {{ $invoice->business->name }} &bull; {{ $invoice->business->address }}
    </div>

</body>
</html>
