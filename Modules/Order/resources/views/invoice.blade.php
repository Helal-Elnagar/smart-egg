<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ __('Invoice') }} #{{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'cairo', sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 14px;
            color: #333;
        }
        
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .invoice-info {
            width: 100%;
            margin-bottom: 20px;
        }
        
        .invoice-details {
            float: left;
            text-align: right;
            width: 48%;
        }
        
        .company-details {
            float: right;
            width: 48%;
        }
        
        .clear {
            clear: both;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: right;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .totals {
            width: 100%;
            margin-top: 30px;
        }
        
        .totals-table {
            width: 50%;
            float: left; /* RTL: left means right side on screen if logic is reversed? No, float left in RTL usually means left side. But we want it aligned. */
            /* Let's use float: left to keep it on the left side (English perspective) which is end of line in RTL? No, start of line. */
            /* Actually in RTL context with direction: rtl:
               float: left puts it on the left side.
               float: right puts it on the right side.
               We want the totals usually at the bottom left or right? 
               The screenshot shows totals on the right side (start of line for RTL?) No, the text is right aligned.
               Let's try to center or keep it clean.
            */
            float: left; 
        }

        .totals-table table {
            width: 100%;
            border: none;
        }
        
        .totals-table td {
            border: none;
            padding: 5px 0;
            text-align: left; /* Value on left */
        }

        .totals-table th {
            border: none;
            background: none;
            padding: 5px 0;
            text-align: right; /* Label on right */
            font-weight: bold;
        }

        .total-row th, .total-row td {
            font-size: 16px;
            font-weight: bold;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            color: #777;
            font-size: 12px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
            font-size: 12px;
        }
        
        .badge-success { background-color: #28a745; }
        .badge-warning { background-color: #ffc107; color: #333; }
        .badge-danger { background-color: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <h2>{{ config('app.name') }}</h2>
            </div>
            
            <div class="invoice-info">
                <div class="company-details">
                    <h3>{{ __('Invoice To') }}:</h3>
                    <p><strong>{{ $order->user->full_name }}</strong></p>
                    @if($order->address)
                        <p>{{ $order->address->address_line_1 }}</p>
                        @if($order->address->address_line_2)
                            <p>{{ $order->address->address_line_2 }}</p>
                        @endif
                        <p>{{ $order->address->city->name ?? '' }} - {{ $order->address->district->name ?? '' }}</p>
                        <p>{{ $order->address->phone }}</p>
                    @else
                        <p>{{ $order->user->email ?? $order->user->phone }}</p>
                    @endif
                </div>
                
                <div class="invoice-details">
                    <h3>{{ __('Invoice Details') }}</h3>
                    <p><strong>{{ __('Invoice Number') }}:</strong> {{ $order->order_number }}</p>
                    <p><strong>{{ __('Date') }}:</strong> {{ $order->created_at->format('Y-m-d') }}</p>
                    <p><strong>{{ __('Status') }}:</strong> {{ $order->status }}</p>
                    <p><strong>{{ __('Payment Method') }}:</strong> {{ $order->paymentMethod->name ?? '-' }}</p>
                </div>
            </div>
            <div class="clear"></div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Product') }}</th>
                    <th>{{ __('Unit Price') }}</th>
                    <th>{{ __('Quantity') }}</th>
                    <th>{{ __('Total') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            {{ $item->product->name ?? $item->product_name ?? '-' }}
                            @if($item->productVariant)
                                <br>
                                <small class="text-muted">
                                    {{ $item->productVariant->variant->name ?? '' }}
                                    @if($item->productVariant->units_per_package)
                                        - {{ $item->productVariant->units_per_package }} {{ __('Units') }}
                                    @endif
                                </small>
                            @endif
                        </td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="totals">
            <div class="totals-table">
                <table>
                    <!-- Product Total -->
                    <tr>
                        <th>{{ __('Products Total') }}</th>
                        <td>{{ number_format($order->subtotal, 2) }} {{ __('SAR') }}</td>
                    </tr>
                    
                    <!-- Coupon Discount -->
                    @if($order->discount > 0)
                        <tr>
                            <th>{{ __('Coupon Discount') }}</th>
                            <td>{{ number_format($order->discount, 2) }} {{ __('SAR') }}</td>
                        </tr>
                    @endif

                    <!-- Total After Discount (Subtotal - Discount) -->
                    @if($order->discount > 0)
                        <tr>
                            <th>{{ __('Total After Discount') }}</th>
                            <td>{{ number_format($order->subtotal - $order->discount, 2) }} {{ __('SAR') }}</td>
                        </tr>
                    @endif

                    <!-- Shipping Fees -->
                    <tr>
                        <th>{{ __('Shipping Fees') }}</th>
                        <td>{{ number_format($order->shipping_price ?? 0, 2) }} {{ __('SAR') }}</td>
                    </tr>

                    <!-- VAT -->
                    <tr>
                        <th>{{ __('VAT') }}</th>
                        <td>{{ number_format($order->vat_amount, 2) }} {{ __('SAR') }}</td>
                    </tr>

                    <!-- Total After Tax (Subtotal - Discount + Shipping + VAT) -->
                    <tr>
                        <th>{{ __('Total After Tax') }}</th>
                        <td>{{ number_format(($order->subtotal - $order->discount) + ($order->shipping_price ?? 0) + $order->vat_amount, 2) }} {{ __('SAR') }}</td>
                    </tr>

                    <!-- Wallet Deduction -->
                    @if($order->wallet_deduction > 0)
                        <tr>
                            <th>{{ __('Wallet Deduction') }}</th>
                            <td>{{ number_format($order->wallet_deduction, 2) }} {{ __('SAR') }}</td>
                        </tr>
                    @endif

                    <!-- Final Total Due -->
                    <tr class="total-row">
                        <th>{{ __('Total Due') }}</th>
                        <td>{{ number_format($order->total, 2) }} {{ __('SAR') }}</td>
                    </tr>
                </table>
            </div>
            <div class="clear"></div>
        </div>
        <div class="clear"></div>
        
        <div class="footer">
            <p>{{ __('Thank you for your business!') }}</p>
            <p>{{ config('app.name') }}</p>
        </div>
    </div>
</body>
</html>
