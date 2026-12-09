<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Sąskaita faktūra {{ $payment_ref }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 20px;
            background-color: #fff;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .logo-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .invoice-title {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .invoice-number {
            text-align: right;
            font-size: 14px;
            margin-bottom: 10px;
            color: #333;
        }

        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .info-box {
            display: table-cell;
            width: 48%;
            vertical-align: top;
        }

        .right-box {
            text-align: left;
        }

        .info-heading {
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        .info-content {
            line-height: 1.4;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            border: 1px solid #000;
        }

        .items-table th {
            background-color: #f0f0f0;
            border-bottom: 1px solid #000;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }

        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .items-table tr:last-child td {
            border-bottom: none;
        }

        .items-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .totals-section {
            margin-top: 20px;
            display: table;
            width: 100%;
        }

        .totals-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }

        .totals-right {
            display: table-cell;
            width: 40%;
            vertical-align: top;
        }

        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }

        .totals-table th {
            text-align: left;
            padding: 5px 10px;
            font-weight: normal;
        }

        .totals-table td {
            text-align: right;
            padding: 5px 0;
        }

        .total-line {
            border-top: 1px solid #000;
            font-weight: bold;
        }

        .notes {
            margin-top: 30px;
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }

        .notes-title {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        @page {
            margin: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header section with logo and invoice details -->
        <div class="header">
            <table width="100%">
                <tr>
                    <td width="50%">
                        <div class="logo-title">{{ config('app.name') }}</div>
                    </td>
                    <td width="50%">
                        <div class="invoice-title">Sąskaita faktūra</div>
                        <div class="invoice-number">Nr: {{ $payment_ref }}</div>
                        <div>Data: {{ $invoice_date }}</div>
                        @if(!empty($period_start) && !empty($period_end))
                            <div>Laikotarpis: {{ $period_start }} - {{ $period_end }}</div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <!-- Sender and Recipient info section -->
        <div class="info-section">
            <!-- Seller/Company info -->
            <div class="info-box">
                <div class="info-heading">Pardavėjas</div>
                <div class="info-content">
                    <strong>{{ config('app.name') }}</strong><br>
                    Adresas: Vilniaus g. 1, Vilnius<br>
                    Tel: +370 694 32000<br>
                    El. paštas: sosvanltd@gmail.lt<br>
                </div>
            </div>

            <!-- Client info -->
            <div class="info-box right-box">
                <div class="info-heading">Pirkėjas</div>
                <div class="info-content">
                    <strong>{{ $business_name }}</strong><br>
                    Įm. kodas: {{ $business_code }}<br>
                    @if($vat_number)
                        PVM kodas: {{ $vat_number }}<br>
                    @endif
                    Adresas: {{ $business_address }}<br>
                    {{ $business_city }} {{ $business_zip_code }}
                </div>
            </div>
        </div>

        <!-- Items table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th width="5%">Nr.</th>
                    <th width="45%">Prekė / Paslauga</th>
                    <th width="10%">Kiekis</th>
                    <th width="15%">Kaina</th>
                    <th width="15%">Suma</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>Siunta {{ $order['code'] }}</td>
                    <td>1</td>
                    <td>{{ number_format($order['price'], 2) }} EUR</td>
                    <td>{{ number_format($order['price'], 2) }} EUR</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals section -->
        <div class="totals-section">
            <div class="totals-left">
                <!-- Vieta papildomai informacijai jei reikia -->
            </div>
            <div class="totals-right">
                <table class="totals-table">
                    <tr class="total-line">
                        <th>Bendra suma:</th>
                        <td>{{ number_format($total_price, 2) }} EUR</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Sąskaita faktūra sugeneruota {{ now()->format('Y-m-d H:i') }}. Dokumentas galioja be parašo.</p>
            <p>{{ config('app.name') }} &copy; {{ date('Y') }} | Visos teisės saugomos</p>
        </div>
    </div>
</body>

</html>
