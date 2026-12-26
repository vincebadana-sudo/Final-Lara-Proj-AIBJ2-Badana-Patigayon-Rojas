<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $category->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <p><strong>Description:</strong> {{ $category->description ?? 'None' }}</p>
                <p><strong>Added on:</strong> {{ $category->created_at->format('F j, Y') }}</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('categories.edit', $category) }}" class="px-4 py-2 bg-gray-800 text-white rounded-md">Edit</a>
                    <a href="{{ route('categories.index') }}" class="px-4 py-2 border rounded-md">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
