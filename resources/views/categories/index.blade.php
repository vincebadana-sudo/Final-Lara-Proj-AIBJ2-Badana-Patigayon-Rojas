<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categories</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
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
                                        @can('delete-records')
                                            <button type="button" class="text-red-600 delete-btn"
                                                    data-url="{{ route('categories.destroy', $category) }}"
                                                    data-name="{{ $category->name }}">Delete</button>
                                        @endcan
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

    <div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96">
            <h3 class="text-lg font-semibold mb-2">Delete category?</h3>
            <p class="mb-4">Are you sure you want to delete <strong id="deleteName"></strong>?</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end gap-2">
                    <button type="button" id="cancelDelete" class="px-4 py-2 border rounded-md">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md">Delete</button>
                </div>
            </form>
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

        // Listen on the whole page, because live search replaces the buttons
        const modal = document.getElementById('deleteModal');

        document.addEventListener('click', (event) => {
            const button = event.target.closest('.delete-btn');
            if (!button) return;

            document.getElementById('deleteName').textContent = button.dataset.name;
            document.getElementById('deleteForm').action = button.dataset.url;
            modal.classList.remove('hidden');
        });

        document.getElementById('cancelDelete').addEventListener('click', () => modal.classList.add('hidden'));
    </script>
</x-app-layout>
