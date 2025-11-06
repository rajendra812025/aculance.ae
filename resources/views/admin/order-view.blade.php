@include('admin/layouts/header')

<style>
    body {
        background-color: #f4f6f9;
    }
    .order-section {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.07);
        padding: 30px;
        margin-bottom: 35px;
    }
    .order-header {
        font-size: 1.5rem;
        font-weight: 600;
        border-left: 5px solid #007bff;
        padding-left: 15px;
        margin-bottom: 25px;
        color: #343a40;
    }
    .order-details-table th {
        background-color: #f8f9fa;
        width: 220px;
        font-weight: 600;
        color: #495057;
        vertical-align: middle;
    }
    .order-details-table td {
        vertical-align: middle;
        font-weight: 500;
        color: #212529;
    }
    .order-item-table th {
        background-color: #e9ecef;
        color: #343a40;
        font-size: 0.95rem;
    }
    .order-item-table td {
        vertical-align: middle;
        font-size: 0.95rem;
    }
    .order-item-table img {
        width: 75px;
        height: 75px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #dee2e6;
        transition: transform 0.3s ease;
    }
    .order-item-table img:hover {
        transform: scale(1.05);
    }
    .order-total {
        font-size: 1.1rem;
        font-weight: 700;
        color: #000;
        background-color: #fff3cd;
    }
    .order-total1 {        
        font-weight: 700;
        color: #000;
        background-color: #fff3cd;
    }
    .btn-back {
        background-color: #007bff;
        color: #fff;
        border: none;
    }
    .btn-back:hover {
        background-color: #0056b3;
        color: #fff !important;
    }

.order-details-table td,
.order-details-table th,
.order-item-table td,
.order-item-table th {
    padding-top: 6px;
    padding-bottom: 6px;
    line-height: 1.5;
}
</style>

<body class="hold-transition sidebar-mini">
<div class="wrapper">
    @include('admin/layouts/sidebar')

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="m-0 text-dark">Order Details</h1>

                    <div class="d-flex gap-2">
                        <!-- PDF Button (Red) -->
                        <a href="{{ route('order.generatePdf', $order->id) }}" class="btn btn-sm btn-danger shadow-sm">
                            <i class="fas fa-file-pdf"></i>
                                <span>PDF</span>
                            <i class="fas fa-arrow-down"></i>
                        </a>&nbsp; &nbsp;
                        <!-- Back Button -->
                        <a href="{{ route('orderHistory') }}" class="btn btn-sm btn-back shadow-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back to Orders
                        </a>
                    </div>
                </div>

            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- Order Summary -->
                <div class="order-section">
                    <div class="order-header">Order Summary</div>
                    <table class="table table-bordered order-details-table">
                        <tr><th>Order ID</th><td>{{ $order->id }}</td></tr>
                        <tr class="order-total1"><th>Client Name</th><td><strong>{{ $order->client_name }}</strong></td></tr>
                        <tr><th>Menu</th><td>{{ $order->title }}</td></tr>
                        <tr><th>Customer Name</th><td>{{ $order->name }}</td></tr>
                        <tr><th>Customer Mobile</th><td>{{ $order->mobile }}</td></tr>
                        <tr><th>Subtotal</th><td>₹{{ number_format($order->subtotal, 2) }}</td></tr>
                        <tr><th>Service Tax({{ $order->service_tax }}%)</th>
                            <td>₹{{ number_format( $order->tax, 2) }}</td></tr>
                        <tr class="order-total"><th>Grand Total</th><td><strong>₹{{ number_format($order->total, 2) }}</strong></td></tr>
                    </table>
                </div>

                <!-- Order Items -->
                <div class="order-section">                    
                    <div class="order-header d-flex justify-content-between align-items-center">
                        <span>Ordered Items</span>
                        <div>
                            @if($order->status == 0)
                            <button class="btn btn-success btn-sm me-2 changeStatus" data-status="1" data-id="{{ $order->id }}">Accept</button>
                            <button class="btn btn-danger btn-sm changeStatus" data-status="2" data-id="{{ $order->id }}">Decline</button>
                            @elseif($order->status == 1)
                            <button class="btn btn-danger btn-sm changeStatus" data-status="2" data-id="{{ $order->id }}">Decline</button>
                            @elseif($order->status == 2)
                            <button class="btn btn-success btn-sm me-2 changeStatus" data-status="1" data-id="{{ $order->id }}">Accept</button>
                            @endif
                        </div>
                    </div>
                    <table id="example1" class="table table-bordered order-item-table text-center align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Item Image</th>
                                <th>Item Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>GST(%)</th>
                                <th>GST Amt.</th>
                                <th>Total (Incl. GST)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach($orderItems as $item)
                                @php
                                    $price = $item->price;
                                    $qty = $item->qty;
                                    $gst = $item->gst ?? 0;

                                    $itemTotal = $price * $qty;
                                    $gstAmount = ($itemTotal * $gst) / 100;
                                    $totalWithGst = $itemTotal + $gstAmount;
                                @endphp
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        @if($item->item_image)
                                            <img src="{{ config('app.url') . '/uploads/menu_items/' . $item->item_image }}" alt="item_image" width="50">
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->item_name }}</td>
                                    <td>₹{{ number_format($price, 2) }}</td>
                                    <td>{{ $qty }}</td>
                                    <td>{{ number_format($gst, 2) }}%</td>
                                    <td>₹{{ number_format($gstAmount, 2) }}</td>
                                    <td>₹{{ number_format($totalWithGst, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>

            </div>
        </section>
    </div>
    @include('admin/layouts/footer')
</div>

<script>
    $(document).ready(function () {           
        $(document).on('click', '.changeStatus', function () {
            var id = $(this).data('id');
            var status = $(this).data('status');

            if (status == 1) {
                confirmationMessage = 'Do you want to Accept this?';
            } else if (status == 2) {
                confirmationMessage = 'Do you want to Reject this?';
            } else {
                confirmationMessage = 'Are you sure?';
            }

            if (confirm(confirmationMessage))
            
            $.ajax({
                url: 'order-change-status',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', status: status,  id: id },
                success: function (response) {
                    console.log(response);
                    location.reload(true);
                },
                error: function (error) {
                    console.error(error);
                }
            });
            
        });
    });
</script>
