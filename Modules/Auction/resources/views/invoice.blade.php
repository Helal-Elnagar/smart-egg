<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>  
    body {
        font-family: 'Cairo', Tahoma, 'DejaVu Sans', sans-serif;
        background:#fff;
        margin:0;
        padding:20px;
        direction:rtl;
        unicode-bidi:embed;
        overflow-x:hidden;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
        .invoice{max-width:1100px; margin:0 auto}
        .header{display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:20px}
        .date{color:#777; font-size:13px}
        h2{margin:0 0 20px; text-align:center; font-size:18px}
        table{width:100%; border-collapse:collapse; text-align:center; font-size:13px; table-layout:auto}
        thead th{background:#000; color:#fff; padding:10px 6px; white-space:nowrap; border-right:1px solid rgba(0,0,0,0.25)}
        tbody td{padding:10px 6px; border-bottom:1px solid #eee; border-right:1px solid rgba(0,0,0,0.18)}
        tbody tr:nth-child(even){background:#fafafa}
        .highlight-row{background:#e57373; color:#fff; font-weight:700}
        .total-row{background:#f2d7d7; font-weight:700}
        .items-table tbody td{border-bottom:2px solid #ddd}
        .section-title{margin:18px 0 8px; font-weight:700; text-align:right}
        @page{size:A4 landscape; margin:8mm}
        @media print {
            body { margin:0; padding:8mm; }
            .header { display:none !important; }
            thead th { background:#000 !important; color:#fff !important; }
            .highlight-row { background:#e57373 !important; color:#fff !important; }
            .total-row { background:#f2d7d7 !important; }
            .items-table tbody td{border-bottom:2px solid #ddd !important}
        }
    </style>
    <link href="https://fonts.bunny.net/css?family=cairo:400,700&display=swap" rel="stylesheet" />
    <title>فاتورة الطلب رقم #{{ $auction->id }} — {{ $auction->created_at? $auction->created_at->format('Y-m-d_H-i') : '' }}</title>
    </head>
<body>
<div class="invoice">
    <div class="header">
        <div class="date">{{ $auction->created_at? $auction->created_at->format('Y-m-d — H:i') : '' }}</div>
        <img src="{{ asset('supplier/images/logo.png') }}" alt="SMART EGG" style="height:55px">
    </div>
    <h2>فاتورة الطلب رقم #{{ $auction->id }}</h2>
    @php
        $acceptedOffer = $auction->offers->where('status','accepted')->first();
        $items = $acceptedOffer ? $acceptedOffer->items : ($auction->relationLoaded('items') ? $auction->items : collect());
        $rowCount = $items ? $items->count() : 0;
        $totalQty = $items ? (int) $items->sum('quantity') : 0;
        
        $farmOffer = $acceptedOffer ? (float) $acceptedOffer->price : null;
        $finalValue = $auction->total_amount ?? null;
        $shipping = $auction->fees_shipping ?? null;
        $insuranceCompany = $auction->relationLoaded('insuranceCompany') ? $auction->insuranceCompany : (\Modules\Company\App\Models\Company::find($auction->insurance_company_id));
        $insurance = ($insuranceCompany && $insuranceCompany->type === \Modules\Company\App\Models\Company::TYPE_INSURANCE) ? (float) $insuranceCompany->fees : null;
        
        $supplierId = $acceptedOffer ? $acceptedOffer->supplier_id : $auction->supplier_id;

        $cartonPrice = $finalValue;
        $platePrice = ($finalValue && $totalQty > 0) ? round(($finalValue / $totalQty), 2) : null;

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
    @endphp
    <table>
        <colgroup>
            <col style="width:8%">
            <col style="width:20%">
            <col style="width:10%">
            <col style="width:6%">
            <col style="width:20%">
            <col style="width:10%">
            <col style="width:10%">
            <col style="width:10%">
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
        @if($items && $items->count() > 0)
            @foreach($items as $index => $item)
                @php
                    // Bourse Price Logic per item
                    $itemBoursePrice = null;
                    if ($supplierId) {
                         $pv = \Modules\Product\Models\ProductVariant::where('supplier_id', $supplierId)
                            ->where('product_id', $item->product_id)
                            ->where('variant_id', $item->variant_id)
                            ->first();
                         if ($pv) {
                             $itemBoursePrice = $pv->price;
                         }
                    }
                    
                    $itemName = ($item->product->name ?? '') . ($item->variant->name ? ' - ' . $item->variant->name : '');
                @endphp
                <tr>
                    @if($index === 0)
                        <td rowspan="{{ $rowCount }}">#{{ $auction->id }}</td>
                    @endif
                    
                    <td>{{ $itemName }}</td>
                    <td>{{ $itemBoursePrice !== null ? number_format($itemBoursePrice, 2) : '-' }}</td>
                    <td>{{ $item->quantity }}</td>

                    @if($index === 0)
                        <td rowspan="{{ $rowCount }}">{{ $farmOffer !== null ? number_format($farmOffer, 2) : '-' }}</td>
                        <td rowspan="{{ $rowCount }}">{{ $insurance !== null ? number_format($insurance, 2) : '-' }}</td>
                        <td rowspan="{{ $rowCount }}">{{ $shipping !== null ? number_format($shipping, 2) : '-' }}</td>
                        <td rowspan="{{ $rowCount }}">{{ $finalValue !== null ? number_format($finalValue, 2) : '-' }}</td>
                    @endif
                </tr>
            @endforeach
        @else
             <tr>
                <td colspan="8">لا يوجد تفاصيل</td>
             </tr>
        @endif
        
        <tr class="highlight-row">
            <td colspan="8">{{ $cartonPrice !== null ? 'سعر الكرتون — ' . number_format($cartonPrice, 2) . ' ريال' : 'سعر الكرتون — -' }}</td>
        </tr>
        <tr class="total-row">
            <td colspan="8">{{ $platePrice !== null ? 'سعر الطبق — ' . number_format($platePrice, 2) . ' ريال' : 'سعر الطبق — -' }}</td>
        </tr>
        </tbody>
    </table>
</div>
<script>
    window.addEventListener('load', function () {
        var fn = 'فاتورة الطلب رقم #{{ $auction->id }} — {{ $auction->created_at? $auction->created_at->format('Y-m-d_H-i') : '' }}';
        document.title = fn;
        setTimeout(function () { window.print(); }, 500);
    });
</script>
</body>
</html>
