<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Error Message Session -->
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- ===== TOTAL NILAI ASET ===== -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 overflow-hidden shadow-lg sm:rounded-xl mb-6">
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold text-indigo-100 uppercase tracking-widest">
                            💰 Total Nilai Aset Inventaris
                        </div>
                        <div class="mt-2 text-4xl font-extrabold text-white tracking-tight">
                            Rp {{ number_format($totalAssetValue, 0, ',', '.') }}
                        </div>
                        <div class="mt-1 text-indigo-200 text-sm">
                            Berdasarkan {{ $totalItems }} barang tercatat
                        </div>
                    </div>
                    <div class="hidden md:block opacity-30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards (Responsive, Mobile First) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Card Total Kategori -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-blue-50 border-l-4 border-blue-500">
                        <div class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Kategori</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalCategories }}</div>
                    </div>
                </div>

                <!-- Card Total Item -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-green-50 border-l-4 border-green-500">
                        <div class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Barang</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalItems }}</div>
                    </div>
                </div>

                <!-- Card Total Stok Masuk Hari Ini -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-yellow-50 border-l-4 border-yellow-500">
                        <div class="text-sm font-medium text-gray-500 uppercase tracking-wide">Stok Masuk (Hari Ini)</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900">{{ $todayStockIn }}</div>
                    </div>
                </div>
            </div>

            <!-- ===== LOW STOCK ALERT ===== -->
            @if($lowStockItems->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl mb-6 border border-red-200">
                <!-- Header Alert -->
                <div class="px-6 py-4 bg-red-50 border-b border-red-200 flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-base font-semibold text-red-700">⚠️ Low Stock Alert</h3>
                        <p class="text-sm text-red-500 mt-0.5">
                            {{ $lowStockItems->count() }} barang memiliki stok di bawah 5 unit — segera lakukan pengisian stok.
                        </p>
                    </div>
                </div>

                <!-- Tabel Low Stock -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">SKU</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Stok Tersisa</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Satuan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($lowStockItems as $index => $item)
                            <tr class="hover:bg-red-50 transition-colors duration-150">
                                <td class="px-6 py-4 text-gray-400 font-medium">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $item->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-500 font-mono text-xs">{{ $item->sku ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $item->category->name ?? 'Tidak terkategori' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($item->quantity == 0)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-600 text-white shadow-sm animate-pulse">
                                            HABIS
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-300">
                                            {{ $item->quantity }} unit
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $item->unit ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <!-- Tidak ada low stock -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl mb-6 border border-green-200">
                <div class="px-6 py-4 bg-green-50 border-b border-green-200 flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-base font-semibold text-green-700">✅ Stok Aman</h3>
                        <p class="text-sm text-green-600 mt-0.5">Semua barang memiliki stok yang cukup (≥ 5 unit). Tidak ada peringatan stok rendah.</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Chart Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Ringkasan Stok 7 Hari Terakhir</h3>
                    <div class="relative w-full h-64">
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('stockChart').getContext('2d');
            
            // Format Data dari Controller
            const labels = {!! json_encode(array_reverse($chartDates)) !!};
            const dataIn = {!! json_encode(array_reverse($chartDataIn)) !!};
            const dataOut = {!! json_encode(array_reverse($chartDataOut)) !!};

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Stok Masuk',
                            data: dataIn,
                            backgroundColor: 'rgba(34, 197, 94, 0.5)', // Tailwind Green 500
                            borderColor: 'rgb(34, 197, 94)',
                            borderWidth: 1
                        },
                        {
                            label: 'Stok Keluar',
                            data: dataOut,
                            backgroundColor: 'rgba(239, 68, 68, 0.5)', // Tailwind Red 500
                            borderColor: 'rgb(239, 68, 68)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
