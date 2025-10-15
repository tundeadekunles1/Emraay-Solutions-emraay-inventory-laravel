<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }} from Inventory Pro</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .company-logo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .company-tagline {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .content {
            padding: 30px;
        }
        
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #1F2937;
        }
        
        .invoice-details {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #3B82F6;
        }
        
        .invoice-number {
            font-size: 20px;
            font-weight: bold;
            color: #3B82F6;
            margin-bottom: 10px;
        }
        
        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .info-item {
            font-size: 14px;
        }
        
        .info-label {
            color: #6B7280;
            font-weight: 500;
        }
        
        .info-value {
            color: #1F2937;
            font-weight: 600;
        }
        
        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: #059669;
            text-align: center;
            padding: 15px;
            background-color: #D1FAE5;
            border-radius: 6px;
            margin: 20px 0;
        }
        
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 10px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: #3B82F6;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2563EB;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: #6B7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #4B5563;
            transform: translateY(-2px);
        }
        
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6B7280;
            font-size: 14px;
        }
        
        .contact-info {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
        }
        
        .contact-item {
            margin: 5px 0;
        }
        
        @media only screen and (max-width: 600px) {
            body {
                padding: 10px;
            }
            
            .invoice-info {
                grid-template-columns: 1fr;
            }
            
            .btn {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="company-logo">INVENTORY PRO</div>
            <div class="company-tagline">Professional Inventory Management Solutions</div>
        </div>
        
        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Dear <strong>{{ $invoice->customer->name }}</strong>,
            </div>
            
            <p>Thank you for your business! We have prepared your invoice and it's ready for review.</p>
            
            <!-- Invoice Details -->
            <div class="invoice-details">
                <div class="invoice-number">Invoice #{{ $invoice->invoice_number }}</div>
                
                <div class="invoice-info">
                    <div class="info-item">
                        <div class="info-label">Invoice Date:</div>
                        <div class="info-value">{{ $invoice->invoice_date->format('M d, Y') }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Due Date:</div>
                        <div class="info-value">{{ $invoice->due_date->format('M d, Y') }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Status:</div>
                        <div class="info-value">{{ ucfirst($invoice->status) }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Items:</div>
                        <div class="info-value">{{ $invoice->items->count() }} products</div>
                    </div>
                </div>
                
                <div class="total-amount">
                    Total Amount: ₦{{ number_format($invoice->total_amount, 2) }}
                </div>
            </div>
            
            <p>Please review the attached invoice and let us know if you have any questions. You can also view the invoice online using the button below.</p>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('invoices.view-pdf', $invoice) }}" class="btn btn-primary">
                    <i class="fas fa-eye"></i> View Invoice Online
                </a>
                
                <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-secondary">
                    <i class="fas fa-download"></i> Download PDF
                </a>
            </div>
            
            @if($invoice->notes)
            <div style="background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; border-radius: 6px; margin: 20px 0;">
                <strong>Notes:</strong><br>
                {{ $invoice->notes }}
            </div>
            @endif
            
            @if($invoice->terms)
            <div style="background-color: #f3f4f6; border-left: 4px solid #6b7280; padding: 15px; border-radius: 6px; margin: 20px 0;">
                <strong>Terms & Conditions:</strong><br>
                {{ $invoice->terms }}
            </div>
            @endif
            
            <p>If you have any questions about this invoice, please don't hesitate to contact us. We're here to help!</p>
            
            <p>Best regards,<br>
            <strong>The Inventory Pro Team</strong></p>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="contact-info">
                <div class="contact-item">
                    <strong>Inventory Pro System</strong>
                </div>
                <div class="contact-item">
                    📧 developers@winnerschapelcanada.org
                </div>
                <div class="contact-item">
                    🌐 www.inventorypro.com
                </div>
                <div class="contact-item">
                    📱 +234 803 XXX XXXX
                </div>
            </div>
            
            <div style="margin-top: 20px; font-size: 12px; color: #9ca3af;">
                This email was sent automatically by the Inventory Pro Management System.<br>
                Please do not reply to this email. For support, contact us directly.
            </div>
        </div>
    </div>
</body>
</html>
