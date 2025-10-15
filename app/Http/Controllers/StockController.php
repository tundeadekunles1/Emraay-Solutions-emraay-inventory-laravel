<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductBatch;
use Carbon\Carbon;

class StockController extends Controller
{
    /**
     * Display stock receiving form
     */
    public function index()
    {
        $products = Product::active()->with('category')->orderBy('name')->get();
        $recentBatches = ProductBatch::with('product.category')
            ->latest('received_date')
            ->take(10)
            ->get();
            
        return view('stock.index', compact('products', 'recentBatches'));
    }

    /**
     * Show form for receiving new stock
     */
    public function create()
    {
        $products = Product::active()->with('category')->orderBy('name')->get();
        return view('stock.receive', compact('products'));
    }

    /**
     * Process stock receiving
     */
    public function receive(Request $request)
    {
        // Debug: Log the request data
        \Log::info('Stock receive request data:', $request->all());
        
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'cost_price' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date|after:today',
            'notes' => 'nullable|string|max:1000',
            'update_selling_price' => 'nullable|boolean',
            'new_suggested_price' => 'nullable|numeric|min:0'
        ]);

        try {
            $product = Product::findOrFail($validated['product_id']);
            \Log::info('Product found:', ['product_id' => $product->id, 'name' => $product->name]);

            // Receive stock using the product's receiveStock method
            $batch = $product->receiveStock(
                $validated['quantity'],
                $validated['cost_price'],
                $validated['supplier'],
                $validated['batch_number'],
                $validated['expiry_date'],
                $validated['notes']
            );
            \Log::info('Batch created:', ['batch_id' => $batch->id]);

            // Update suggested price if requested
            if (isset($validated['update_selling_price']) && $validated['update_selling_price'] && $validated['new_suggested_price']) {
                $product->update(['suggested_price' => $validated['new_suggested_price']]);
                \Log::info('Suggested price updated to:', ['new_price' => $validated['new_suggested_price']]);
            }

            return redirect()->route('stock.index')
                ->with('success', "Successfully received {$validated['quantity']} units of {$product->name} at ₦{$validated['cost_price']} each. New weighted average cost: ₦{$product->fresh()->weighted_average_cost}");
        } catch (\Exception $e) {
            \Log::error('Stock receive error:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()
                ->withErrors(['error' => 'An error occurred while receiving stock: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Show batch history for a product
     */
    public function showBatches($productId)
    {
        $product = Product::with('category')->findOrFail($productId);
        $batches = $product->batches()
            ->orderBy('received_date', 'desc')
            ->paginate(15);

        return view('stock.batches', compact('product', 'batches'));
    }

    /**
     * Show batch details
     */
    public function showBatch($batchId)
    {
        $batch = ProductBatch::with('product.category')->findOrFail($batchId);
        return view('stock.batch-details', compact('batch'));
    }

    /**
     * Get product details for AJAX
     */
    public function getProductDetails($productId)
    {
        $product = Product::with('activeBatches')->findOrFail($productId);
        
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'current_cost' => $product->cost_price,
            'current_suggested_price' => $product->suggested_price,
            'current_stock' => $product->stock_quantity,
            'weighted_average_cost' => $product->weighted_average_cost,
            'current_profit_margin' => $product->current_profit_margin,
            'batches' => $product->activeBatches->map(function($batch) {
                return [
                    'id' => $batch->id,
                    'batch_number' => $batch->batch_number,
                    'cost_price' => $batch->cost_price,
                    'quantity_remaining' => $batch->quantity_remaining,
                    'received_date' => $batch->received_date->format('Y-m-d'),
                    'supplier' => $batch->supplier
                ];
            })
        ]);
    }

    /**
     * Update selling price
     */
    public function updateSuggestedPrice(Request $request, $productId)
    {
        $validated = $request->validate([
            'suggested_price' => 'required|numeric|min:0'
        ]);

        $product = Product::findOrFail($productId);
        $product->update(['suggested_price' => $validated['suggested_price']]);

        return response()->json([
            'success' => true,
            'message' => 'Suggested price updated successfully',
            'new_profit_margin' => $product->fresh()->current_profit_margin,
            'new_profit_per_unit' => $product->fresh()->current_profit_per_unit
        ]);
    }

    /**
     * Create a premium batch for remaining stock (Optional - Advanced Feature)
     */
    public function createPremiumBatch(Request $request, $productId)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'premium_selling_price' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255'
        ]);

        $product = Product::findOrFail($productId);
        
        // Check if we have enough stock
        if ($product->stock_quantity < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Not enough stock available']);
        }

        // Create a premium batch with special pricing
        $batch = $product->batches()->create([
            'batch_number' => 'PREMIUM-' . strtoupper(uniqid()),
            'cost_price' => $product->cost_price, // Keep original cost
            'quantity_received' => $validated['quantity'],
            'quantity_remaining' => $validated['quantity'],
            'received_date' => now(),
            'supplier' => 'Premium Batch',
            'notes' => $validated['reason']
        ]);

        // Update the product's selling price for this batch
        $product->update(['selling_price' => $validated['premium_selling_price']]);

        return redirect()->route('stock.batches', $productId)
            ->with('success', "Created premium batch with selling price ₦{$validated['premium_selling_price']}");
    }
}