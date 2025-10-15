<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class InvoicesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate = null, $endDate = null, $status = null)
    {
        $this->startDate = $startDate ?? now()->startOfMonth();
        $this->endDate = $endDate ?? now()->endOfMonth();
        $this->status = $status;
    }

    public function collection()
    {
        $query = Invoice::with(['customer', 'items.product'])
            ->whereBetween('invoice_date', [$this->startDate, $this->endDate]);

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Invoice #',
            'Customer',
            'Invoice Date',
            'Due Date',
            'Status',
            'Subtotal (₦)',
            'Tax Amount (₦)',
            'Discount (₦)',
            'Total Amount (₦)',
            'Items Count',
            'Payment Status',
            'Notes'
        ];
    }

    public function map($invoice): array
    {
        $subtotal = $invoice->items->sum('total_price');
        $taxAmount = $invoice->tax_rate ? ($subtotal * $invoice->tax_rate / 100) : 0;
        $discount = $invoice->discount_amount ?? 0;
        $total = $subtotal + $taxAmount - $discount;

        return [
            $invoice->invoice_number,
            $invoice->customer->name ?? 'N/A',
            $invoice->invoice_date->format('Y-m-d'),
            $invoice->due_date ? $invoice->due_date->format('Y-m-d') : 'N/A',
            ucfirst($invoice->status),
            number_format($subtotal, 2),
            number_format($taxAmount, 2),
            number_format($discount, 2),
            number_format($total, 2),
            $invoice->items->count(),
            $this->getPaymentStatus($invoice),
            $invoice->notes ?? 'N/A'
        ];
    }

    private function getPaymentStatus($invoice)
    {
        if ($invoice->status === 'paid') {
            return 'Paid';
        } elseif ($invoice->status === 'overdue') {
            return 'Overdue';
        } elseif ($invoice->status === 'sent') {
            return 'Pending Payment';
        } else {
            return 'Draft';
        }
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '059669'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Auto-filter
        $sheet->setAutoFilter('A1:L' . ($sheet->getHighestRow()));

        // Column alignment
        $sheet->getStyle('A:A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C:D')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E:E')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F:I')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('J:J')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('K:K')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Add title
        $sheet->insertNewRowBefore(1, 2);
        $sheet->mergeCells('A1:L1');
        $sheet->setCellValue('A1', 'Inventory Pro Management System - Invoices Export');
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

        $sheet->mergeCells('A2:L2');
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

        // Status-based row coloring
        $highestRow = $sheet->getHighestRow();
        for ($row = 4; $row <= $highestRow; $row++) {
            $status = $sheet->getCell('E' . $row)->getValue();
            if ($status === 'Overdue') {
                $sheet->getStyle('A' . $row . ':L' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->setStartColor(['rgb' => 'FEF2F2']);
            } elseif ($status === 'Paid') {
                $sheet->getStyle('A' . $row . ':L' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->setStartColor(['rgb' => 'F0FDF4']);
            }
        }

        return $sheet;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15, // Invoice #
            'B' => 25, // Customer
            'C' => 15, // Invoice Date
            'D' => 15, // Due Date
            'E' => 12, // Status
            'F' => 15, // Subtotal
            'G' => 15, // Tax Amount
            'H' => 15, // Discount
            'I' => 18, // Total Amount
            'J' => 12, // Items Count
            'K' => 18, // Payment Status
            'L' => 30, // Notes
        ];
    }
}
