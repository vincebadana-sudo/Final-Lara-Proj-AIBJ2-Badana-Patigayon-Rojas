<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SaleController extends Controller
{
    private function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'sale_date' => 'required|date',
            'customer_name' => 'nullable|string|max:100',
            'status' => 'required|in:pending,completed,cancelled',
        ];
    }

    public function index(Request $request)
    {
        $sales = Sale::with('product')
            ->when($request->search, function ($q, $s) {
                $q->where('customer_name', 'like', "%{$s}%")
                  ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$s}%"));
            })
            ->latest('sale_date')
            ->latest('id')
            ->paginate(5)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $product = Product::findOrFail($data['product_id']);
        $data['total'] = $product->price * $data['quantity'];

        Sale::create($data);

        return redirect()->route('sales.index')->with('success', 'Sale recorded successfully.');
    }

    public function show(Sale $sale)
    {
        $sale->load('product');

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $products = Product::orderBy('name')->get();

        return view('sales.edit', compact('sale', 'products'));
    }

    public function update(Request $request, Sale $sale)
    {
        $data = $request->validate($this->rules());

        $product = Product::findOrFail($data['product_id']);
        $data['total'] = $product->price * $data['quantity'];

        $sale->update($data);

        return redirect()->route('sales.index')->with('success', 'Sale updated successfully.');
    }

    public function destroy(Sale $sale)
    {
        Gate::authorize('delete-records');

        $sale->delete();

        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully.');
    }
}