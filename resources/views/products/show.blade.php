<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $product->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <p><strong>Description:</strong> {{ $product->description ?? 'None' }}</p>
                <p><strong>Price:</strong> ₱{{ number_format($product->price, 2) }}</p>
                <p><strong>Stock:</strong> {{ $product->stock }}</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="px-4 py-2 bg-gray-800 text-white rounded-md">Edit</a>
                    <a href="{{ route('products.index') }}" class="px-4 py-2 border rounded-md">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>