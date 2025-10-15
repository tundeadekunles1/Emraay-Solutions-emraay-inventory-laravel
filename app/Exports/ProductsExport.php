<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $category;
    protected $stockStatus;

    public function __construct($category = null, $stockStatus = null)
    {
        $this->category = $category;
        $this->stockStatus = $stockStatus;
    }

    public function collection()
    {
        $query = Product::with(['category', 'saleItems.sale']);

        if ($this->category) {
            $query->where('category_id', $this->category);
        }

        if ($this->stockStatus === 'low') {
            $query->where('stock_quantity', '<=', \DB::raw('min_stock_level'));
        } elseif ($this->stockStatus === 'out') {
            $query->where('stock_quantity', 0);
        } elseif ($this->stockStatus === 'in') {
            $query->where('stock_quantity', '>', 0);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'SKU',
            'Product Name',
            'Category',
            'Description',
            'Cost Price (₦)',
            'Selling Price (₦)',
            'Stock Quantity',
            'Min Stock Level',
            'Unit',
            'Status',
            'Total Sold',
            'Total Revenue (₦)',
            'Profit Margin (%)',
            'Last Updated'
        ];
    }

    public function map($product): array
    {
        $totalSold = $product->saleItems->sum('quantity');
        $totalRevenue = $product->saleItems->sum('total_price');
        $costPrice = $product->cost_price ?? 0;
        $sellingPrice = $product->selling_price ?? 0;
        
        $profitMargin = 0;
        if ($costPrice > 0 && $sellingPrice > 0) {
            $profitMargin = (($sellingPrice - $costPrice) / $costPrice) * 100;
        }

        $status = 'Active';
        if ($product->stock_quantity <= 0) {
            $status = 'Out of Stock';
        } elseif ($product->stock_quantity <= $product->min_stock_level) {
            $status = 'Low Stock';
        }

        return [
            $product->sku ?? 'N/A',
            $product->name,
            $product->category->name ?? 'Uncategorized',
            $product->description ?? 'N/A',
            number_format($costPrice, 2),
            number_format($sellingPrice, 2),
            $product->stock_quantity,
            $product->min_stock_level,
            $product->unit ?? 'pcs',
            $status,
            $totalSold,
            number_format($totalRevenue, 2),
            number_format($profitMargin, 1),
            $product->updated_at->format('Y-m-d H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:N1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'DC2626'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Auto-filter
        $sheet->setAutoFilter('A1:N' . ($sheet->getHighestRow()));

        // Column alignment
        $sheet->getStyle('A:A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C:C')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G:H')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('I:I')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('J:J')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('K:K')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E:F')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('L:L')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('M:M')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('N:N')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Add title
        $sheet->insertNewRowBefore(1, 2);
        $sheet->mergeCells('A1:N1');
        $sheet->setCellValue('A1', 'Inventory Pro Management System - Products Export');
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

        $sheet->mergeCells('A2:N2');
        $sheet->setCellValue('A2', 'Export Date: ' . now()->format('M d, Y H:i:s'));
        $sheet->getStyle('A2')->applyFromArray([
            'font' => [
                'size' => 12,
                'color' => ['rgb' => '6B7280'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Status-based row coloring
        $highestRow = $sheet->getHighestRow();
        for ($row = 4; $row <= $highestRow; $row++) {
            $status = $sheet->getCell('J' . $row)->getValue();
            $stockQuantity = $sheet->getCell('G' . $row)->getValue();
            $minStock = $sheet->getCell('H' . $row)->getValue();

            if ($status === 'Out of Stock') {
                $sheet->getStyle('A' . $row . ':N' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->setStartColor(['rgb' => 'FEF2F2']);
            } elseif ($status === 'Low Stock') {
                $sheet->getStyle('A' . $row . ':N' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->setStartColor(['rgb' => 'FFFBEB']);
            }
        }

        return $sheet;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15, // SKU
            'B' => 30, // Product Name
            'C' => 20, // Category
            'D' => 40, // Description
            'E' => 15, // Cost Price
            'F' => 15, // Selling Price
            'G' => 15, // Stock Quantity
            'H' => 15, // Min Stock Level
            'I' => 10, // Unit
            'J' => 15, // Status
            'K' => 15, // Total Sold
            'L' => 18, // Total Revenue
            'M' => 15, // Profit Margin
            'N' => 20, // Last Updated
        ];
    }
}
