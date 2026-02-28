<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->invoice_no }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f9f9f9;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #007bff;
            font-size: 28px;
            margin: 0;
        }

        .clinic-info {
            text-align: center;
            margin-bottom: 30px;
        }

        .clinic-info p {
            margin: 5px 0;
            font-size: 14px;
        }

        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 15px;
            background-color: #e9f4ff;
            border-radius: 8px;
        }

        .invoice-details div {
            flex: 1;
        }

        .invoice-details p {
            margin: 5px 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 14px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .totals {
            text-align: right;
            margin-top: 20px;
        }

        .totals h3 {
            margin: 10px 0;
            font-size: 18px;
            color: #007bff;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>Dental Clinic Invoice</h1>
        </div>

        {{-- Clinic Information --}}
        <div class="clinic-info">
            <h2>{{ $clinic->clinic_name ?? 'Clinic Name' }}</h2>
            <p><strong>Address:</strong> {{ $clinic->clinic_address ?? '' }}</p>
            <p><strong>Contact:</strong> {{ $clinic->contact_no ?? '' }}</p>
            <p><strong>Email:</strong> {{ $clinic->clinic_email ?? '' }}</p>
        </div>

        {{-- Invoice Details --}}
        <div class="invoice-details">
            <div>
                <p><strong>Invoice No:</strong> {{ $invoice->invoice_no }}</p>
                <p><strong>Patient:</strong> {{ $invoice->treatment_record->patient->patient_name ?? 'N/A' }}</p>
            </div>
            <div>
                <p><strong>Payment Date:</strong> {{ $invoice->payment_date }}</p>
                <!-- <p><strong>Processed By:</strong> {{ $invoice->processed_by }}</p> -->
            </div>
        </div>

        {{-- Items Table --}}
        <table>
            <thead>
                <tr>
                    <th>Treatment</th>
                    <th>Quantity</th>
                    <th>Unit Amount</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->treatment_record->items as $item)
                <tr>
                    <td>{{ $item->treatment->name ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>P{{ number_format($item->unit_amount, 2) }}</td>
                    <td>P{{ number_format($item->total_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totals Section --}}
        <div class="totals">
            @php
            // Handles both decimal (0.10) and percentage (10) representations.
            $rawDiscount = $invoice->discount ?? 0;
            $discountPercent = $rawDiscount <= 1 ? ($rawDiscount * 100) : $rawDiscount;
                @endphp
                <h3>Discount: {{ number_format($discountPercent, 0) }}%</h3>
                <h3>Grand Total: P{{ number_format($invoice->grand_total, 2) }}</h3>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>Thank you for choosing our dental clinic. We appreciate your trust in us for your oral health needs.</p>
        </div>
    </div>
</body>

</html>