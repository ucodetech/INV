<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $sale->sale_number }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; max-width: 300px; margin: 0 auto; color: #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .border-b { border-bottom: 1px dashed #000; margin-bottom: 5px; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 3px 0; }
        .footer { margin-top: 20px; font-size: 12px; }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center border-b">
        <div class="font-bold" style="font-size: 16px;">{{ config('app.name', 'INVENTORY') }}</div>
        <div>Market Vendor Store</div>
        <div>Lagos, Nigeria</div>
    </div>
    
    <div class="border-b">
        <div>Date: {{ $sale->sale_date->format('d/m/Y H:i') }}</div>
        <div>Receipt: {{ $sale->sale_number }}</div>
        <div>Cashier: {{ $sale->user->name }}</div>
        @if($sale->customer_name)
        <div>Customer: {{ $sale->customer_name }}</div>
        @endif
        <div>Type: {{ ucfirst($sale->sale_type) }}</div>
    </div>

    <table class="border-b">
        <thead>
            <tr style="text-align: left;">
                <th>Item</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>{{ $item->product_name }}<br><small>@ {{ number_format($item->unit_price, 0) }}</small></td>
                <td class="text-right">{{ $item->quantity + 0 }}</td>
                <td class="text-right">{{ number_format($item->total, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table style="margin-top: 5px;">
        <tr>
            <td>Subtotal:</td>
            <td class="text-right">{{ number_format($sale->subtotal, 2) }}</td>
        </tr>
        @if($sale->discount > 0)
        <tr>
            <td>Discount:</td>
            <td class="text-right">-{{ number_format($sale->discount, 2) }}</td>
        </tr>
        @endif
        <tr class="font-bold">
            <td>Total:</td>
            <td class="text-right">₦{{ number_format($sale->total, 2) }}</td>
        </tr>
    </table>
    
    <div class="border-b" style="margin-top: 5px;">
        Payment: {{ ucfirst($sale->payment_method) }}
        <span class="text-right" style="float: right;">Status: {{ ucfirst($sale->status) }}</span>
    </div>

    <div class="text-center footer">
        Thank you for your patronage!<br>
        Goods bought in good condition are not returnable after payment.
    </div>
</body>
</html>
