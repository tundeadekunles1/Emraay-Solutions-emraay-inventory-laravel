<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Product;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\InvoicesExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\InvoiceSent;
use Illuminate\Support\Facades\Mail;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['customer', 'items'])
            ->when(request('search'), function($query, $search) {
                $query->where('invoice_number', 'like', "%{$search}%")
                      ->orWhereHas('customer', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->when(request('status'), function($query, $status) {
                $query->where('status', $status);
            })
            ->when(request('date_from'), function($query, $date) {
                $query->where('invoice_date', '>=', $date);
            })
            ->when(request('date_to'), function($query, $date) {
                $query->where('invoice_date', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'total' => Invoice::count(),
            'draft' => Invoice::where('status', 'draft')->count(),
            'sent' => Invoice::where('status', 'sent')->count(),
            'paid' => Invoice::where('status', 'paid')->count(),
            'overdue' => Invoice::overdue()->count(),
            'totalAmount' => Invoice::sum('total_amount'),
            'outstandingAmount' => Invoice::whereNotIn('status', ['paid', 'cancelled'])->sum('total_amount'),
        ];

        return view('invoices.index', compact('invoices', 'stats'));
    }

    public function create()
    {
        $customers = Customer::active()->ordered()->get();
        $products = Product::active()->with('category')->get();
        $invoiceNumber = Invoice::generateInvoiceNumber();
        
        return view('invoices.create', compact('customers', 'products', 'invoiceNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after:invoice_date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0|max:100',
            'items.*.discount_rate' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
            'terms' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'customer_id' => $request->customer_id,
                'status' => 'draft',
                'invoice_date' => $request->invoice_date,
                'due_date' => $request->due_date,
                'notes' => $request->notes,
                'terms' => $request->terms,
                'subtotal' => 0,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => 0,
            ]);

            $subtotal = 0;
            $taxAmount = 0;
            $discountAmount = 0;

            foreach ($request->items as $item) {
                $invoiceItem = $invoice->items()->create([
                    'product_id' => $item['product_id'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'tax_rate' => $item['tax_rate'] ?? 0,
                    'discount_rate' => $item['discount_rate'] ?? 0,
                ]);

                $subtotal += $invoiceItem->subtotal;
                $taxAmount += $invoiceItem->tax_amount;
                $discountAmount += $invoiceItem->discount_amount;
            }

            $invoice->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $subtotal + $taxAmount - $discountAmount,
            ]);
        });

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice created successfully!');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'items.product.category']);
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'Cannot edit a paid invoice.');
        }

        $customers = Customer::active()->ordered()->get();
        $products = Product::active()->with('category')->get();
        $invoice->load(['items.product']);
        
        return view('invoices.edit', compact('invoice', 'customers', 'products'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'Cannot edit a paid invoice.');
        }

        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after:invoice_date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0|max:100',
            'items.*.discount_rate' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
            'terms' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $invoice) {
            $invoice->update([
                'customer_id' => $request->customer_id,
                'invoice_date' => $request->invoice_date,
                'due_date' => $request->due_date,
                'notes' => $request->notes,
                'terms' => $request->terms,
            ]);

            // Delete existing items
            $invoice->items()->delete();

            $subtotal = 0;
            $taxAmount = 0;
            $discountAmount = 0;

            foreach ($request->items as $item) {
                $invoiceItem = $invoice->items()->create([
                    'product_id' => $item['product_id'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'tax_rate' => $item['tax_rate'] ?? 0,
                    'discount_rate' => $item['discount_rate'] ?? 0,
                ]);

                $subtotal += $invoiceItem->subtotal;
                $taxAmount += $invoiceItem->tax_amount;
                $discountAmount += $invoiceItem->discount_amount;
            }

            $invoice->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $subtotal + $taxAmount - $discountAmount,
            ]);
        });

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice updated successfully!');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'Cannot delete a paid invoice.');
        }

        $invoice->delete();
        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully!');
    }

    public function updateStatus(Request $request, Invoice $invoice)
    {
        $request->validate([
            'status' => 'required|in:draft,sent,paid,cancelled',
            'payment_method' => 'required_if:status,paid',
            'reference_number' => 'nullable|string',
        ]);

        $data = ['status' => $request->status];

        if ($request->status === 'paid') {
            $data['paid_date'] = now();
            $data['paid_amount'] = $invoice->total_amount;
            $data['payment_method'] = $request->payment_method;
            $data['reference_number'] = $request->reference_number;
        }

        $invoice->update($data);

        return back()->with('success', 'Invoice status updated successfully!');
    }

    public function export(Request $request)
    {
        $startDate = $request->get('date_from') ? Carbon::parse($request->get('date_from')) : now()->startOfMonth();
        $endDate = $request->get('date_to') ? Carbon::parse($request->get('date_to')) : now()->endOfMonth();
        $status = $request->get('status');
        
        $filename = 'invoices_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new InvoicesExport($startDate, $endDate, $status), $filename);
    }

    public function generatePdf(Invoice $invoice)
    {
        // Load the invoice with relationships
        $invoice->load(['customer', 'items.product']);
        
        // Generate PDF
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
        
        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');
        
        // Generate filename
        $filename = 'invoice_' . $invoice->invoice_number . '_' . $invoice->invoice_date->format('Y-m-d') . '.pdf';
        
        // Return PDF for download
        return $pdf->download($filename);
    }

    public function viewPdf(Invoice $invoice)
    {
        // Load the invoice with relationships
        $invoice->load(['customer', 'items.product']);
        
        // Generate PDF
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
        
        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');
        
        // Return PDF for viewing in browser
        return $pdf->stream('invoice_' . $invoice->invoice_number . '.pdf');
    }

    public function sendEmail(Invoice $invoice)
    {
        try {
            // Check if customer has email
            if (!$invoice->customer->email) {
                return back()->with('error', 'Customer does not have an email address.');
            }

            // Send email
            Mail::to($invoice->customer->email)->send(new InvoiceSent($invoice));

            // Update invoice status to sent if it was draft
            if ($invoice->status === 'draft') {
                $invoice->update(['status' => 'sent']);
            }

            return back()->with('success', 'Invoice email sent successfully to ' . $invoice->customer->email);
        } catch (\Exception $e) {
            \Log::error('Failed to send invoice email: ' . $e->getMessage());
            return back()->with('error', 'Failed to send invoice email. Please check your email configuration.');
        }
    }
}
