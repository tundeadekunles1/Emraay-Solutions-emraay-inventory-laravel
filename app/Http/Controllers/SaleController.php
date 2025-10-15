<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleItem;
use App\Models\Payment;
use App\Models\SerialNumber;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = Sale::with(['customer', 'user'])
            ->when(request('search'), function($query, $search) {
                $query->where('invoice_number', 'like', "%{$search}%")
                      ->orWhereHas('customer', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->when(request('status'), function($query, $status) {
                $query->where('status', $status);
            })
            ->when(request('date'), function($query, $date) {
                $query->whereDate('sale_date', $date);
            })
            ->latest('sale_date')
            ->paginate(15);

        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::active()->with('category')->get();
        $customers = Customer::active()->orderBy('name')->get();
        
        \Log::info('Sales create method called', [
            'products_count' => $products->count(),
            'customers_count' => $customers->count(),
            'user_id' => auth()->id(),
            'first_product' => $products->first()?->name
        ]);
        
        return view('sales.create', compact('products', 'customers'));
    }

    /**
     * Show the POS interface
     */
    public function pos()
    {
        $products = Product::active()->with('category')->get();
        $customers = Customer::active()->orderBy('name')->get();
        $categories = \App\Models\Category::orderBy('name')->get();
        
        return view('sales.pos', compact('products', 'customers', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.serial_number' => 'nullable|string',
            'payment_methods' => 'required|array|min:1',
            'payment_methods.*.method' => 'required|in:cash,card,bank_transfer,mobile_money',
            'payment_methods.*.amount' => 'required|numeric|min:0',
            'payment_methods.*.reference' => 'nullable|string',
            'admin_notes' => 'nullable|string',
            'customer_notes' => 'nullable|string',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0'
        ]);

        // Calculate totals
        $subtotal = collect($validated['items'])->sum(function($item) {
            return $item['quantity'] * $item['unit_price'];
        });
        
        $total = $subtotal - ($validated['discount_amount'] ?? 0) + ($validated['tax_amount'] ?? 0);
        $amountPaid = collect($validated['payment_methods'])->sum('amount');
        $balance = $total - $amountPaid;

        // Create sale
        $sale = Sale::create([
            'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'customer_id' => null, // No customer ID for battery store mode
            'user_id' => auth()->id() ?? 1, // Default user for now
            'status' => $balance > 0 ? 'pending' : 'completed',
            'subtotal' => $subtotal,
            'discount_amount' => $validated['discount_amount'] ?? 0,
            'tax_amount' => $validated['tax_amount'] ?? 0,
            'total_amount' => $total,
            'amount_paid' => $amountPaid,
            'balance' => $balance,
            'admin_notes' => $validated['admin_notes'],
            'customer_notes' => $validated['customer_notes'],
            'sale_date' => Carbon::now()
        ]);

        // Create sale items and update inventory
        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            
            // Calculate profit data
            $suggestedPrice = $product->suggested_price;
            $actualPrice = $item['unit_price'];
            $costPrice = $product->cost_price;
            $profitAmount = $actualPrice - $costPrice;
            $profitMargin = $costPrice > 0 ? (($profitAmount / $costPrice) * 100) : 0;
            
            // Create sale item
            $saleItem = SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['product_id'],
                'product_name' => $product->name,
                'product_sku' => $product->sku,
                'quantity' => $item['quantity'],
                'unit_price' => $actualPrice,
                'suggested_price' => $suggestedPrice,
                'cost_price' => $costPrice,
                'profit_amount' => $profitAmount,
                'profit_margin' => $profitMargin,
                'subtotal' => $item['quantity'] * $actualPrice,
                'total_amount' => $item['quantity'] * $actualPrice
            ]);

            // Update product stock using batch management
            $unfulfilledQuantity = $product->reduceBatchStock($item['quantity']);
            
            if ($unfulfilledQuantity > 0) {
                // Handle case where there's not enough stock
                return back()->withErrors(['items' => "Insufficient stock for {$product->name}. Only " . ($item['quantity'] - $unfulfilledQuantity) . " units available."]);
            }

            // Handle serial number if required
            if ($product->requires_serial) {
                if (empty($item['serial_number'])) {
                    // Rollback the sale if serial number is missing for required products
                    $sale->delete();
                    return response()->json([
                        'success' => false,
                        'message' => "Serial number is required for {$product->name}. Please enter a serial number for warranty tracking."
                    ], 400);
                }
                
                SerialNumber::create([
                    'sale_id' => $sale->id,
                    'sale_item_id' => $saleItem->id,
                    'product_id' => $item['product_id'],
                    'serial_number' => $item['serial_number'],
                    'warranty_details' => 'Standard warranty',
                    'warranty_expiry' => Carbon::now()->addMonths(18), // 18 months for batteries
                    'status' => 'active'
                ]);
            }
        }

        // Create payments
        foreach ($validated['payment_methods'] as $payment) {
            Payment::create([
                'sale_id' => $sale->id,
                'payment_method' => $payment['method'],
                'amount' => $payment['amount'],
                'reference' => $payment['reference'],
                'payment_date' => Carbon::now()
            ]);
        }

        // Customer balance management removed for battery store mode

        return response()->json([
            'success' => true,
            'sale_id' => $sale->id,
            'invoice_number' => $sale->invoice_number,
            'message' => 'Sale completed successfully!'
        ]);
    }

    /**
     * Process a POS sale
     */
    public function processSale(Request $request)
    {
        try {
            \Log::info('Sale processing started');
            
            // Get the sale data from the store method by temporarily capturing it
            $saleData = null;
            
            // Override the redirect behavior temporarily
            $originalMethod = $request->method();
            
            // Process the sale manually to get the sale object
            $validated = $request->validate([
                'customer_name' => 'nullable|string|max:255',
                'customer_email' => 'nullable|email|max:255',
                'customer_phone' => 'nullable|string|max:20',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
                'items.*.serial_number' => 'nullable|string',
                'payment_methods' => 'required|array|min:1',
                'payment_methods.*.method' => 'required|in:cash,card,bank_transfer,mobile_money',
                'payment_methods.*.amount' => 'required|numeric|min:0',
                'payment_methods.*.reference' => 'nullable|string',
                'admin_notes' => 'nullable|string',
                'customer_notes' => 'nullable|string',
                'discount_amount' => 'nullable|numeric|min:0',
                'tax_amount' => 'nullable|numeric|min:0'
            ]);

            // Calculate totals
            $subtotal = collect($validated['items'])->sum(function($item) {
                return $item['quantity'] * $item['unit_price'];
            });
            
            $total = $subtotal - ($validated['discount_amount'] ?? 0) + ($validated['tax_amount'] ?? 0);
            $amountPaid = collect($validated['payment_methods'])->sum('amount');
            $balance = $total - $amountPaid;

            // Create sale
            $sale = Sale::create([
                'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'customer_id' => null,
                'user_id' => auth()->id() ?? 1,
                'status' => $balance > 0 ? 'pending' : 'completed',
                'subtotal' => $subtotal,
                'discount_amount' => $validated['discount_amount'] ?? 0,
                'tax_amount' => $validated['tax_amount'] ?? 0,
                'total_amount' => $total,
                'amount_paid' => $amountPaid,
                'balance' => $balance,
                'admin_notes' => $validated['admin_notes'],
                'customer_notes' => $validated['customer_notes'],
                'sale_date' => Carbon::now()
            ]);

            // Create sale items and update stock
            foreach ($validated['items'] as $item) {
                $product = Product::find($item['product_id']);
                
                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price']
                ]);

                // Update product stock
                if ($product) {
                    $product->decrement('stock_quantity', $item['quantity']);
                }

                // Handle serial numbers if provided
                if (!empty($item['serial_number'])) {
                    SerialNumber::create([
                        'sale_id' => $sale->id,
                        'sale_item_id' => $saleItem->id,
                        'product_id' => $item['product_id'],
                        'serial_number' => $item['serial_number'],
                        'status' => 'active'
                    ]);
                }
            }

            // Create payments
            foreach ($validated['payment_methods'] as $payment) {
                Payment::create([
                    'sale_id' => $sale->id,
                    'payment_method' => $payment['method'],
                    'amount' => $payment['amount'],
                    'reference' => $payment['reference'],
                    'payment_date' => Carbon::now()
                ]);
            }
            
            \Log::info('Sale processing completed successfully', ['sale_id' => $sale->id]);
            
            return response()->json([
                'success' => true,
                'sale_id' => $sale->id,
                'invoice_number' => $sale->invoice_number,
                'message' => 'Sale completed successfully!'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Sale processing error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the sale. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sale = Sale::with(['customer', 'user', 'items.product', 'payments', 'serialNumbers'])->findOrFail($id);
        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sale = Sale::with(['customer', 'items.product', 'payments'])->findOrFail($id);
        $products = Product::active()->with('category')->get();
        $customers = Customer::active()->orderBy('name')->get();
        
        return view('sales.edit', compact('sale', 'products', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $sale = Sale::findOrFail($id);
        
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'status' => 'required|in:pending,completed,cancelled,refunded',
            'admin_notes' => 'nullable|string',
            'customer_notes' => 'nullable|string'
        ]);

        $sale->update($validated);

        return redirect()->route('sales.index')
            ->with('success', 'Sale updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sale = Sale::findOrFail($id);
        
        // Check if sale can be deleted (only pending sales)
        if ($sale->status !== 'pending') {
            return redirect()->route('sales.index')
                ->with('error', 'Only pending sales can be deleted.');
        }

        // Restore product stock
        foreach ($sale->items as $item) {
            $item->product->increment('stock_quantity', $item->quantity);
        }

        // Delete related records
        $sale->items()->delete();
        $sale->payments()->delete();
        $sale->serialNumbers()->delete();
        $sale->delete();

        return redirect()->route('sales.index')
            ->with('success', 'Sale deleted successfully!');
    }
}
