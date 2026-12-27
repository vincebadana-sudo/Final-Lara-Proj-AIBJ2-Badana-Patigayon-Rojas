<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 px-6 py-10 rounded-2xl shadow-md text-center text-white"
                 style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('images/background.jpg') }}') center / cover no-repeat;">
                <h3 class="font-serif text-2xl sm:text-3xl font-bold">Welcome, {{ Auth::user()->name }}!</h3>
                <p class="mt-2">Here is how Daily Grind is doing.</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-t-4 border-cafe-accent">
                    <p class="text-sm text-cafe-button font-bold">Products</p>
                    <p class="mt-1 text-2xl sm:text-3xl font-bold text-cafe-brown">{{ $totalProducts }}</p>
                </div>
                <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-t-4 border-cafe-accent">
                    <p class="text-sm text-cafe-button font-bold">Completed Sales</p>
                    <p class="mt-1 text-2xl sm:text-3xl font-bold text-cafe-brown">{{ $totalSales }}</p>
                </div>
                <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-t-4 border-cafe-accent">
                    <p class="text-sm text-cafe-button font-bold">Revenue</p>
                    <p class="mt-1 text-2xl sm:text-3xl font-bold text-cafe-brown">₱{{ number_format($revenue, 2) }}</p>
                </div>
                <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-t-4 border-cafe-accent">
                    <p class="text-sm text-cafe-button font-bold">Pending Orders</p>
                    <p class="mt-1 text-2xl sm:text-3xl font-bold text-cafe-brown">{{ $pendingOrders }}</p>
                </div>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md">
                <h3 class="font-serif text-xl font-bold text-cafe-brown mb-4">Quantity Sold per Product</h3>
                <div class="relative h-72 sm:h-96">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('salesChart'), {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Units sold',
                    data: @json($chartData),
                    backgroundColor: '#c98a3a',
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    </script>
</x-app-layout>