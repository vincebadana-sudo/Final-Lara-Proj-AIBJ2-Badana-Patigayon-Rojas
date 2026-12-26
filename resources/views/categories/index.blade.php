<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categories</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <a href="{{ route('categories.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded-md">+ Add Category</a>

            <form method="GET" action="{{ route('categories.index') }}" class="mb-4">
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Search categories..."
                       autocomplete="off" class="border-gray-300 rounded-md shadow-sm w-64">
            </form>

            <div id="results">
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($categories as $category)
                                <tr>
                                    <td class="px-6 py-4">{{ $category->name }}</td>
                                    <td class="px-6 py-4">{{ $category->description ?? 'None' }}</td>
                                    <td class="px-6 py-4 flex gap-3">
                                        <a href="{{ route('categories.show', $category) }}" class="text-blue-600">View</a>
                                        <a href="{{ route('categories.edit', $category) }}" class="text-green-600">Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-6 py-4 text-center text-gray-500">No categories found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $categories->links() }}</div>
            </div>
        </div>
    </div>

    <script>
        const searchBox = document.getElementById('search');
        let timer;

        searchBox.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(liveSearch, 300); // wait until typing stops
        });

        async function liveSearch() {
            const search = searchBox.value;
            const url = "{{ route('categories.index') }}?search=" + encodeURIComponent(search);
            const response = await fetch(url);
            const html = await response.text();

            if (search !== searchBox.value) return; // a newer search is coming

            const page = new DOMParser().parseFromString(html, 'text/html');
            document.getElementById('results').innerHTML = page.getElementById('results').innerHTML;
        }
    </script>
</x-app-layout>
