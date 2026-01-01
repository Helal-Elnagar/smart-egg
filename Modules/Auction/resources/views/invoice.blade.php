<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ __('Invoice') }} #{{ $auction->id }}</title>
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
            float: left; 
        }

        .totals-table table {
            width: 100%;
            border: none;
        }
        
        .totals-table td {
            border: none;
            padding: 5px 0;
            text-align: left; 
        }

        .totals-table th {
            border: none;
            background: none;
            padding: 5px 0;
            text-align: right; 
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
                    <p><strong>{{ $auction->organization->full_name ?? '' }}</strong></p>
                    <p><strong>{{ __('Tax Number') }}:</strong> {{ $auction->organization->tax_number ?? '-' }}</p>
                    @if($auction->address)
                        <p>{{ $auction->address->address_line_1 }}</p>
                        @if($auction->address->address_line_2)
                            <p>{{ $auction->address->address_line_2 }}</p>
                        @endif
                        <p>{{ $auction->address->city->name ?? '' }} - {{ $auction->address->district->name ?? '' }}</p>
                        <p>{{ $auction->address->phone }}</p>
                    @endif
                </div>
                
                <div class="invoice-details">
                    <h3>{{ __('Invoice Details') }}</h3>
                    <p><strong>{{ __('Invoice Number') }}:</strong> #{{ $auction->id }}</p>
                    <p><strong>{{ __('Date') }}:</strong> {{ $auction->created_at->format('Y-m-d') }}</p>
                    <p><strong>{{ __('Status') }}:</strong> {{ $auction->status->label() }}</p>
                    <p><strong>{{ __('Payment Method') }}:</strong> {{ $auction->paymentMethod->name ?? '-' }}</p>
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
                @php
                    $acceptedOffer = $auction->offers->where('status', \Modules\Auction\Enums\AuctionStatus::ACCEPTED->value)->first() 
                                     ?? $auction->offers->first(); // Fallback if needed, but should be accepted one.
                    $items = $acceptedOffer ? $acceptedOffer->items : [];
                @endphp

                @foreach($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            {{ $item->product->name ?? '-' }}
                            @if($item->variant)
                                <br>
                                <small class="text-muted">
                                    {{ $item->variant->name ?? '' }}
                                </small>
                            @endif
                        </td>
                        <td>{{ number_format($item->price / ($item->quantity > 0 ? $item->quantity : 1), 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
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
                        <td>{{ number_format($auction->total_amount - $auction->fees_vat - $auction->fees_shipping - $auction->fees_purchase - $auction->fees_financial_operations - $auction->fees_minimum_adjustment, 2) }} {{ __('SAR') }}</td>
                    </tr>
                    
                    <!-- Shipping Fees -->
                    <tr>
                        <th>{{ __('Shipping Fees') }}</th>
                        <td>{{ number_format($auction->fees_shipping, 2) }} {{ __('SAR') }}</td>
                    </tr>

                     <!-- Financial Operations Fees -->
                     @if($auction->fees_financial_operations > 0)
                     <tr>
                         <th>{{ __('Financial Operations Fees') }}</th>
                         <td>{{ number_format($auction->fees_financial_operations, 2) }} {{ __('SAR') }}</td>
                     </tr>
                     @endif

                     <!-- Platform Commission -->
                     @if($auction->fees_platform_commission > 0)
                     <tr>
                         <th>{{ __('Platform Commission') }}</th>
                         <td>{{ number_format($auction->fees_platform_commission, 2) }} {{ __('SAR') }}</td>
                     </tr>
                     @endif

                    <!-- VAT -->
                    <tr>
                        <th>{{ __('VAT') }}</th>
                        <td>{{ number_format($auction->fees_vat, 2) }} {{ __('SAR') }}</td>
                    </tr>

                    <!-- Final Total Due -->
                    <tr class="total-row">
                        <th>{{ __('Total Due') }}</th>
                        <td>{{ number_format($auction->total_amount, 2) }} {{ __('SAR') }}</td>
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