<?php

namespace App\Exports;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $period;
    protected $startDate;
    protected $endDate;

    public function __construct($period = 'month', $startDate = null, $endDate = null)
    {
        $this->period = $period;
        $this->startDate = $startDate ?? now()->startOfMonth();
        $this->endDate = $endDate ?? now()->endOfMonth();
    }

    public function collection()
    {
        $data = collect();

        // Sales Data
        $sales = Sale::whereBetween('sale_date', [$this->startDate, $this->endDate])
            ->with(['customer', 'saleItems.product'])
            ->get();

        foreach ($sales as $sale) {
            foreach ($sale->saleItems as $item) {
                $data->push([
                    'type' => 'Sale',
                    'date' => $sale->sale_date->format('Y-m-d'),
                    'reference' => $sale->invoice_number,
                    'customer' => $sale->customer->name ?? 'Walk-in Customer',
                    'product' => $item->product->name ?? 'Unknown Product',
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->total_price,
                    'status' => $sale->status,
                    'payment_method' => $sale->payment_method ?? 'N/A'
                ]);
            }
        }

        // Product Performance
        $products = Product::withSum(['saleItems as total_sold' => function($query) {
            $query->whereHas('sale', function($q) {
                $q->whereBetween('sale_date', [$this->startDate, $this->endDate]);
            });
        }], 'quantity')
        ->withSum(['saleItems as total_revenue' => function($query) {
            $query->whereHas('sale', function($q) {
                $q->whereBetween('sale_date', [$this->startDate, $this->endDate]);
            });
        }], 'total_price')
        ->get();

        foreach ($products as $product) {
            if ($product->total_sold > 0) {
                $data->push([
                    'type' => 'Product Performance',
                    'date' => $this->startDate->format('Y-m-d') . ' to ' . $this->endDate->format('Y-m-d'),
                    'reference' => $product->sku ?? 'N/A',
                    'customer' => 'N/A',
                    'product' => $product->name,
                    'quantity' => $product->total_sold,
                    'unit_price' => $product->selling_price,
                    'total' => $product->total_revenue,
                    'status' => $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock',
                    'payment_method' => 'N/A'
                ]);
            }
        }

        // Customer Spending
        $customers = Customer::withSum(['sales as total_spent' => function($query) {
            $query->whereBetween('sale_date', [$this->startDate, $this->endDate]);
        }], 'total_amount')
        ->whereHas('sales', function($query) {
            $query->whereBetween('sale_date', [$this->startDate, $this->endDate]);
        })
        ->get();

        foreach ($customers as $customer) {
            if ($customer->total_spent > 0) {
                $data->push([
                    'type' => 'Customer Spending',
                    'date' => $this->startDate->format('Y-m-d') . ' to ' . $this->endDate->format('Y-m-d'),
                    'reference' => 'CUST-' . $customer->id,
                    'customer' => $customer->name,
                    'product' => 'N/A',
                    'quantity' => $customer->sales->count(),
                    'unit_price' => 'N/A',
                    'total' => $customer->total_spent,
                    'status' => $customer->is_active ? 'Active' : 'Inactive',
                    'payment_method' => 'N/A'
                ]);
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Report Type',
            'Date/Period',
            'Reference',
            'Customer',
            'Product',
            'Quantity',
            'Unit Price (₦)',
            'Total Amount (₦)',
            'Status',
            'Payment Method'
        ];
    }

    public function map($row): array
    {
        return [
            $row['type'],
            $row['date'],
            $row['reference'],
            $row['customer'],
            $row['product'],
            $row['quantity'],
            number_format($row['unit_price'], 2),
            number_format($row['total'], 2),
            $row['status'],
            $row['payment_method']
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '3B82F6'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Auto-filter
        $sheet->setAutoFilter('A1:J' . ($sheet->getHighestRow()));

        // Column alignment
        $sheet->getStyle('A:A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B:B')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F:F')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G:J')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Add title
        $sheet->insertNewRowBefore(1, 2);
        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', 'Inventory Pro Management System - Reports Export');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '1F2937'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        $sheet->mergeCells('A2:J2');
        $sheet->setCellValue('A2', 'Period: ' . $this->startDate->format('M d, Y') . ' to ' . $this->endDate->format('M d, Y'));
        $sheet->getStyle('A2')->applyFromArray([
            'font' => [
                'size' => 12,
                'color' => ['rgb' => '6B7280'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        return $sheet;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // Report Type
            'B' => 15, // Date/Period
            'C' => 15, // Reference
            'D' => 25, // Customer
            'E' => 30, // Product
            'F' => 12, // Quantity
            'G' => 15, // Unit Price
            'H' => 18, // Total Amount
            'I' => 15, // Status
            'J' => 18, // Payment Method
        ];
    }
}
