<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['product', 'customer', 'staff'])
            ->latest()
            ->get();

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('full_name')->get();

        return view('sales.create', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = $validated['quantity'];

            if ($quantity > $product->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Insufficient stock. Only {$product->stock_quantity} unit(s) available.",
                ]);
            }

            $totalPrice = $product->price * $quantity;

            Sale::create([
                'product_id' => $product->id,
                'customer_id' => $validated['customer_id'] ?? null,
                'sold_by' => auth()->id(),
                'quantity' => $quantity,
                'total_price' => $totalPrice,
            ]);

            $product->decrement('stock_quantity', $quantity);
        });

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sale recorded successfully!');
    }

    public function show(Sale $sale)
    {
        $sale->load(['product', 'customer', 'staff']);

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        return redirect()->route('sales.show', $sale);
    }

    public function update(Request $request, Sale $sale)
    {
        return redirect()
            ->route('sales.show', $sale)
            ->with('error', 'Completed sales transactions cannot be edited.');
    }

    public function destroy(Sale $sale)
    {
        return redirect()
            ->route('sales.index')
            ->with('error', 'Completed sales transactions cannot be deleted.');
    }
}
