<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Users</h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto sm:px-6">
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            @foreach ($users as $user)
                <div class="flex justify-between py-2 border-b">
                    <span>{{ $user->name }} ({{ $user->email }}), {{ $user->role }}</span>

                    <div class="flex gap-3">
                        @if ($user->role === 'pending')
                            <form method="POST" action="{{ route('users.approve', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button class="text-green-600">Approve</button>
                            </form>
                        @endif

                        @if ($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}"
                                  onsubmit="return confirm('Delete this account?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>