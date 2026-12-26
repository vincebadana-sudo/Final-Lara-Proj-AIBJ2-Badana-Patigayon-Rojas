<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sale #{{ $sale->id }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <p><strong>Product:</strong> {{ $sale->product->name }}</p>
                <p><strong>Quantity:</strong> {{ $sale->quantity }}</p>
                <p><strong>Total:</strong> ₱{{ number_format($sale->total, 2) }}</p>
                <p><strong>Date:</strong> {{ $sale->sale_date }}</p>
                <p><strong>Customer:</strong> {{ $sale->customer_name ?? 'Walk-in' }}</p>
                <p><strong>Status:</strong> {{ ucfirst($sale->status) }}</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('sales.edit', $sale) }}" class="px-4 py-2 bg-gray-800 text-white rounded-md">Edit</a>
                    <a href="{{ route('sales.index') }}" class="px-4 py-2 border rounded-md">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>