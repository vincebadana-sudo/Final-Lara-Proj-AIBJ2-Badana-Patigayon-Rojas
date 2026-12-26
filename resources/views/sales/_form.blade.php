<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Product</label>
    <select name="product_id" id="product_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">-- Select a product --</option>
        @foreach ($products as $product)
            <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                {{ old('product_id', $sale->product_id ?? '') == $product->id ? 'selected' : '' }}>
                {{ $product->name }} (₱{{ number_format($product->price, 2) }})
            </option>
        @endforeach
    </select>
    @error('product_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Quantity</label>
    <input type="number" min="1" name="quantity" id="quantity" value="{{ old('quantity', $sale->quantity ?? 1) }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('quantity') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Total (auto-computed)</label>
    <input type="text" id="total_preview" readonly
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100">
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Sale Date</label>
    <input type="date" name="sale_date" value="{{ old('sale_date', $sale->sale_date ?? now()->toDateString()) }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('sale_date') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Customer Name (optional)</label>
    <input type="text" name="customer_name" value="{{ old('customer_name', $sale->customer_name ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('customer_name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Status</label>
    <select name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        @foreach (['completed', 'pending', 'cancelled'] as $status)
            <option value="{{ $status }}" {{ old('status', $sale->status ?? 'completed') == $status ? 'selected' : '' }}>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
    @error('status') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<script>
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    const totalPreview = document.getElementById('total_preview');

    function updateTotal() {
        const option = productSelect.options[productSelect.selectedIndex];
        const price = parseFloat(option.dataset.price || 0);
        const qty = parseInt(quantityInput.value || 0);
        totalPreview.value = price && qty ? '₱' + (price * qty).toFixed(2) : '';
    }

    productSelect.addEventListener('change', updateTotal);
    quantityInput.addEventListener('input', updateTotal);
    updateTotal();
</script>