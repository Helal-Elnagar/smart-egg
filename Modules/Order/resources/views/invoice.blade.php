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
            background-color: #000;
            color: #fff;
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

        .highlight-row { background:#e57373; color:#fff; }
        .total-row { background:#f2d7d7; }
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
        @php
            $totalQty = (int) ($order->orderItems?->sum('quantity') ?? 0);
            $finalValue = (float) ($order->total ?? 0);
            $shipping = (float) ($order->shipping_price ?? 0);
            $insurance = $order->purchase_fee ?? null;
            // Get bourse price from the first order item's product variant
            $firstItem = $order->orderItems->first();
            $boursePrice = $firstItem && $firstItem->productVariant ? $firstItem->productVariant->price : null;
            $orderDetails = null;
            $farmOffer = (float) ((($order->subtotal ?? 0) - ($order->discount ?? 0)) + ($order->vat_amount ?? 0));
            $cartonPrice = $finalValue;
            $platePrice = ($totalQty > 0) ? round(($finalValue / $totalQty), 2) : null;
            $headers = [
                'رقم الطلب',
                'تفاصيل الطلب',
                'سعر البورصة',
                'الكمية',
                'عرض السعر من المزرعة (شامل الضريبة)',
                'قيمة التأمين',
                'قيمة الشحن',
                'القيمة النهائية',
            ];
            $farmOfferHeader = 'عرض السعر من المزرعة (شامل الضريبة)';
            $rowData = [
                '#'.$order->order_number,
                $orderDetails ?? '-',
                $boursePrice !== null ? number_format($boursePrice, 2) : '-',
                $totalQty > 0 ? $totalQty : '-',
                $farmOffer > 0 ? number_format($farmOffer, 2) : '-',
                $insurance !== null ? number_format($insurance, 2) : '-',
                number_format($shipping, 2),
                $finalValue > 0 ? number_format($finalValue, 2) : '-',
            ];
        @endphp
        <table>
            <colgroup>
                <col style="width:12%">
                <col style="width:12%">
                <col style="width:10%">
                <col style="width:10%">
                <col style="width:28%">
                <col style="width:10%">
                <col style="width:10%">
                <col style="width:8%">
            </colgroup>
            <thead>
                <tr>
                    @foreach($headers as $h)
                        @if($h === $farmOfferHeader)
                            <th class="farm-offer">{{ $h }}</th>
                        @else
                            <th>{{ $h }}</th>
                        @endif
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    @foreach($rowData as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
                <tr class="highlight-row">
                    <td colspan="11">{{ $cartonPrice !== null ? 'سعر الكرتون — ' . number_format($cartonPrice, 2) . ' ريال' : 'سعر الكرتون — -' }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="11">{{ $platePrice !== null ? 'سعر الطبق — ' . number_format($platePrice, 2) . ' ريال' : 'سعر الطبق — -' }}</td>
                </tr>
            </tbody>
        </table>
        
        <div class="footer">
            <p>{{ __('Thank you for your business!') }}</p>
            <p>{{ config('app.name') }}</p>
        </div>
    </div>
</body>
</html>
