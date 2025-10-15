<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            background: #fff;
        }
        
        .invoice-header {
            border-bottom: 3px solid #3B82F6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-info {
            float: left;
            width: 60%;
        }
        
        .company-logo {
            font-size: 24px;
            font-weight: bold;
            color: #3B82F6;
            margin-bottom: 10px;
        }
        
        .company-details {
            font-size: 12px;
            color: #666;
            line-height: 1.4;
        }
        
        .invoice-details {
            float: right;
            width: 35%;
            text-align: right;
        }
        
        .invoice-number {
            font-size: 18px;
            font-weight: bold;
            color: #3B82F6;
            margin-bottom: 10px;
        }
        
        .invoice-date {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .due-date {
            font-size: 14px;
            color: #DC2626;
            font-weight: bold;
        }
        
        .clear {
            clear: both;
        }
        
        .customer-section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #3B82F6;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        
        .customer-info {
            font-size: 14px;
            line-height: 1.4;
        }
        
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .invoice-table th {
            background: #F3F4F6;
            padding: 12px 8px;
            text-align: left;
            font-size: 12px;
            font-weight: bold;
            color: #374151;
            border-bottom: 2px solid #E5E7EB;
        }
        
        .invoice-table td {
            padding: 12px 8px;
            border-bottom: 1px solid #E5E7EB;
            font-size: 12px;
        }
        
        .invoice-table .item-description {
            width: 40%;
        }
        
        .invoice-table .item-quantity {
            width: 15%;
            text-align: center;
        }
        
        .invoice-table .item-price {
            width: 20%;
            text-align: right;
        }
        
        .invoice-table .item-total {
            width: 25%;
            text-align: right;
            font-weight: bold;
        }
        
        .totals-section {
            float: right;
            width: 300px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .total-row.grand-total {
            font-size: 18px;
            font-weight: bold;
            color: #3B82F6;
            border-top: 2px solid #E5E7EB;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-draft { background: #F3F4F6; color: #6B7280; }
        .status-sent { background: #DBEAFE; color: #1E40AF; }
        .status-paid { background: #D1FAE5; color: #065F46; }
        .status-overdue { background: #FEE2E2; color: #991B1B; }
        .status-cancelled { background: #FEF3C7; color: #92400E; }
        
        .page-break {
            page-break-before: always;
        }
        
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <!-- Invoice Header -->
    <div class="invoice-header">
        <div class="company-info">
            <div class="company-logo">INVENTORY PRO</div>
            <div class="company-details">
                123 Business Street<br>
                Lagos, Nigeria<br>
                Phone: +234 803 XXX XXXX<br>
                        Email: info@inventorypro.com<br>
        Website: www.inventorypro.com
            </div>
        </div>
        
        <div class="invoice-details">
            <div class="invoice-number">INVOICE #{{ $invoice->invoice_number }}</div>
            <div class="invoice-date">Date: {{ $invoice->invoice_date->format('M d, Y') }}</div>
            <div class="due-date">Due: {{ $invoice->due_date->format('M d, Y') }}</div>
            <div style="margin-top: 10px;">
                <span class="status-badge status-{{ $invoice->status }}">
                    {{ ucfirst($invoice->status) }}
                </span>
            </div>
        </div>
        <div class="clear"></div>
    </div>
    
    <!-- Customer Information -->
    <div class="customer-section">
        <div class="section-title">Bill To:</div>
        <div class="customer-info">
            <strong>{{ $invoice->customer->name }}</strong><br>
            @if($invoice->customer->email)
                {{ $invoice->customer->email }}<br>
            @endif
            @if($invoice->customer->phone)
                {{ $invoice->customer->phone }}<br>
            @endif
            @if($invoice->customer->address)
                {{ $invoice->customer->address }}
            @endif
        </div>
    </div>
    
    <!-- Invoice Items Table -->
    <table class="invoice-table">
        <thead>
            <tr>
                <th class="item-description">Description</th>
                <th class="item-quantity">Qty</th>
                <th class="item-price">Unit Price</th>
                <th class="item-total">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td class="item-description">
                    <strong>{{ $item->product->name }}</strong>
                    @if($item->description)
                        <br><small style="color: #666;">{{ $item->description }}</small>
                    @endif
                </td>
                <td class="item-quantity">{{ $item->quantity }}</td>
                <td class="item-price">₦{{ number_format($item->unit_price, 2) }}</td>
                <td class="item-total">₦{{ number_format($item->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Totals Section -->
    <div class="totals-section">
        <div class="total-row">
            <span>Subtotal:</span>
            <span>₦{{ number_format($invoice->items->sum('total_price'), 2) }}</span>
        </div>
        
        @if($invoice->tax_amount > 0)
        <div class="total-row">
            <span>Tax ({{ $invoice->tax_rate ?? 0 }}%):</span>
            <span>₦{{ number_format($invoice->tax_amount, 2) }}</span>
        </div>
        @endif
        
        @if($invoice->discount_amount > 0)
        <div class="total-row">
            <span>Discount:</span>
            <span>-₦{{ number_format($invoice->discount_amount, 2) }}</span>
        </div>
        @endif
        
        <div class="total-row grand-total">
            <span>Total:</span>
            <span>₦{{ number_format($invoice->total_amount, 2) }}</span>
        </div>
    </div>
    <div class="clear"></div>
    
    <!-- Notes and Terms -->
    @if($invoice->notes || $invoice->terms)
    <div style="margin-top: 30px;">
        @if($invoice->notes)
        <div style="margin-bottom: 20px;">
            <div class="section-title">Notes:</div>
            <div style="font-size: 12px; line-height: 1.4;">{{ $invoice->notes }}</div>
        </div>
        @endif
        
        @if($invoice->terms)
        <div>
            <div class="section-title">Terms & Conditions:</div>
            <div style="font-size: 12px; line-height: 1.4;">{{ $invoice->terms }}</div>
        </div>
        @endif
    </div>
    @endif
    
    <!-- Footer -->
    <div class="footer">
        <p>Thank you for your business!</p>
        <p>This is a computer-generated invoice. No signature required.</p>
        <p>Generated on {{ now()->format('M d, Y \a\t g:i A') }}</p>
    </div>
</body>
</html>
