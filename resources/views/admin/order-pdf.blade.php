<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Quotation</title>
    <style>
        @font-face {
            font-family: 'DejaVu Sans';
            font-style: normal;
            font-weight: normal;
            src: url('{{ public_path('fonts/DejaVuSans.ttf') }}') format('truetype');
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 14px;
            margin: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .logo {
            width: 100px;
            height: auto;
            max-height: 60px;
            object-fit: contain;
        }
        .company-details {
            text-align: center;
            flex-grow: 1;
            font-size: 14px;
        }
        .company-details h2 {
            margin: 0;
            font-size: 20px;
        }
        .info, .summary {
            margin-bottom: 10px;
        }
        .info p {
            margin: 3px 0; /* Reduce top and bottom spacing */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border: 1px solid #ccc;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }
        thead {
            background-color: #eaeaea;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .summary-box {
            width: 300px;
            float: right;
            border: 1px solid #ccc;
            margin-top: 20px;
            background-color: #fafafa;
        }
        .summary-box table {
            width: 100%;
            border: none;
        }
        .summary-box td {
            padding: 5px 10px;
            border: none;
        }
        .text-right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
        /* Clearfix for float */
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        .text-center {
            text-align: center;            
        }
    </style>
</head>
<body>

    <div class="header">
        @if($order->logo && file_exists(public_path('uploads/logo/' . $order->logo)))
            <img src="{{ public_path('uploads/logo/' . $order->logo) }}" class="logo" alt="Client Logo">
        @endif

        <div class="company-details">
            <h2>{{ $order->client_name }}</h2>
            <div>{{ $order->address }}</div>
            <div>Phone: {{ $order->client_mobile }} | Email: {{ $order->email ?? 'N/A' }}</div>
        </div>
    </div>

    <h3 style="text-align: center; margin-bottom: 10px;">{{ $order->title }}</h3>

    <div class="info">
        <p><strong>Order Date:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y') }}</p>
        <p><strong>Customer Name:</strong> {{ $order->name }}</p>        
        <p><strong>Customer No.:</strong> {{ $order->mobile }}</p>        
    </div>

    <div class="clearfix">
        <table>
            <thead>
                <tr>
                    <th rowspan="2">#</th>
                    <th rowspan="2">Items</th>
                    <th rowspan="2">Price</th>
                    <th rowspan="2">Qty</th>
                    <th colspan="2" class="text-center">GST</th>
                    <th rowspan="2">Total (Incl. GST)</th>
                </tr>
                <tr>
                    <th class="text-center">%</th>
                    <th class="text-center">Amount</th>
                </tr>
            </thead>

            <tbody>
                @foreach($orderItems as $index => $item)
                    @php
                        $itemTotal = $item->qty * $item->price;
                        $gst = $item->gst ?? 0;
                        $gstAmount = ($itemTotal * $gst) / 100;
                        $totalInclGst = $itemTotal + $gstAmount;
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->item_name }}</td>
                        <td class="text-right">₹{{ number_format($item->price, 2) }}</td>
                        <td class="text-center">{{ $item->qty }}</td>
                        <td class="text-center">{{ number_format($gst, 2) }}</td>
                        <td class="text-right">₹{{ number_format($gstAmount, 2) }}</td>
                        <td class="text-right">₹{{ number_format($totalInclGst, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary-box">
            <table>
                <tr>
                    <td class="bold">Sub Total</td>
                    <td class="text-right">₹{{ number_format($order->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td class="bold">Service Tax ({{ $order->service_tax }}%)</td>
                    <td class="text-right">₹{{ number_format($order->tax, 2) }}</td>
                </tr>
                <tr>
                    <td class="bold">Total</td>
                    <td class="text-right bold">₹{{ number_format($order->total, 2) }}</td>
                </tr>
            </table>
        </div>
    </div>


</body>
</html>
