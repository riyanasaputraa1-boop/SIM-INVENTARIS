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
                <div class="mb-4 px-4 py-3 rounded relative" style="background-color:#3b1c1c;border:1px solid #ef4444;color:#fca5a5;" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- ===== TOTAL NILAI ASET ===== -->
            <div class="overflow-hidden shadow-lg sm:rounded-xl mb-6" style="background:linear-gradient(135deg,#4338ca,#7c3aed);">
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold uppercase tracking-widest" style="color:#c7d2fe;">
                            💰 Total Nilai Aset Inventaris
                        </div>
                        <div class="mt-2 text-4xl font-extrabold tracking-tight" style="color:#ffffff;">
                            Rp {{ number_format($totalAssetValue, 0, ',', '.') }}
                        </div>
                        <div class="mt-1 text-sm" style="color:#a5b4fc;">
                            Berdasarkan {{ $totalItems }} barang tercatat
                        </div>
                    </div>
                    <div class="hidden md:block opacity-30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20" style="color:#ffffff;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Card Total Kategori -->
                <div class="overflow-hidden shadow-sm sm:rounded-lg" style="background-color:#1e293b;border:1px solid #334155;">
                    <div class="p-6" style="border-left:4px solid #3b82f6;">
                        <div class="text-sm font-medium uppercase tracking-wide" style="color:#94a3b8;">Total Kategori</div>
                        <div class="mt-2 text-3xl font-bold" style="color:#f1f5f9;">{{ $totalCategories }}</div>
                    </div>
                </div>

                <!-- Card Total Item -->
                <div class="overflow-hidden shadow-sm sm:rounded-lg" style="background-color:#1e293b;border:1px solid #334155;">
                    <div class="p-6" style="border-left:4px solid #22c55e;">
                        <div class="text-sm font-medium uppercase tracking-wide" style="color:#94a3b8;">Total Barang</div>
                        <div class="mt-2 text-3xl font-bold" style="color:#f1f5f9;">{{ $totalItems }}</div>
                    </div>
                </div>

                <!-- Card Total Stok Masuk Hari Ini -->
                <div class="overflow-hidden shadow-sm sm:rounded-lg" style="background-color:#1e293b;border:1px solid #334155;">
                    <div class="p-6" style="border-left:4px solid #eab308;">
                        <div class="text-sm font-medium uppercase tracking-wide" style="color:#94a3b8;">Stok Masuk (Hari Ini)</div>
                        <div class="mt-2 text-3xl font-bold" style="color:#f1f5f9;">{{ $todayStockIn }}</div>
                    </div>
                </div>
            </div>

            <!-- ===== LOW STOCK ALERT ===== -->
            @if($lowStockItems->count() > 0)
            <div class="overflow-hidden shadow-sm sm:rounded-xl mb-6" style="background-color:#1e293b;border:1px solid #7f1d1d;">
                <!-- Header Alert -->
                <div class="px-6 py-4 flex items-center gap-3" style="background-color:#450a0a;border-bottom:1px solid #7f1d1d;">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full" style="background-color:#7f1d1d;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" style="color:#fca5a5;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-base font-semibold" style="color:#fca5a5;">⚠️ Low Stock Alert</h3>
                        <p class="text-sm mt-0.5" style="color:#f87171;">
                            {{ $lowStockItems->count() }} barang memiliki stok di bawah 5 unit — segera lakukan pengisian stok.
                        </p>
                    </div>
                </div>

                <!-- Tabel Low Stock -->
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm" style="border-collapse:collapse;">
                        <thead>
                            <tr style="background-color:#0f172a;">
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#94a3b8;">#</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#94a3b8;">Nama Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#94a3b8;">SKU</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#94a3b8;">Kategori</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider" style="color:#94a3b8;">Stok Tersisa</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color:#94a3b8;">Satuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockItems as $index => $item)
                            <tr style="border-bottom:1px solid #334155;transition:background-color 0.15s;" onmouseenter="this.style.backgroundColor='#1a1a2e'" onmouseleave="this.style.backgroundColor='transparent'">
                                <td class="px-6 py-4 font-medium" style="color:#64748b;">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium" style="color:#f1f5f9;">{{ $item->name }}</div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs" style="color:#94a3b8;">{{ $item->sku ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" style="background-color:rgba(99,102,241,0.2);color:#a5b4fc;">
                                        {{ $item->category->name ?? 'Tidak terkategori' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($item->quantity == 0)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold shadow-sm animate-pulse" style="background-color:#dc2626;color:#ffffff;">
                                            HABIS
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold" style="background-color:rgba(239,68,68,0.2);color:#fca5a5;border:1px solid rgba(239,68,68,0.4);">
                                            {{ $item->quantity }} unit
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4" style="color:#94a3b8;">{{ $item->unit ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <!-- Tidak ada low stock -->
            <div class="overflow-hidden shadow-sm sm:rounded-xl mb-6" style="background-color:#1e293b;border:1px solid #166534;">
                <div class="px-6 py-4 flex items-center gap-3" style="background-color:rgba(22,101,52,0.2);border-bottom:1px solid #166534;">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full" style="background-color:rgba(22,163,74,0.2);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" style="color:#4ade80;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-base font-semibold" style="color:#4ade80;">✅ Stok Aman</h3>
                        <p class="text-sm mt-0.5" style="color:#86efac;">Semua barang memiliki stok yang cukup (≥ 5 unit). Tidak ada peringatan stok rendah.</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Chart Section -->
            <div class="overflow-hidden shadow-sm sm:rounded-lg" style="background-color:#1e293b;border:1px solid #334155;">
                <div class="p-6">
                    <h3 class="text-lg font-medium mb-4" style="color:#f1f5f9;">Ringkasan Stok 7 Hari Terakhir</h3>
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
                            backgroundColor: 'rgba(34, 197, 94, 0.5)',
                            borderColor: 'rgb(34, 197, 94)',
                            borderWidth: 1
                        },
                        {
                            label: 'Stok Keluar',
                            data: dataOut,
                            backgroundColor: 'rgba(239, 68, 68, 0.5)',
                            borderColor: 'rgb(239, 68, 68)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: { color: '#cbd5e1' }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, color: '#94a3b8' },
                            grid: { color: 'rgba(51,65,85,0.5)' }
                        },
                        x: {
                            ticks: { color: '#94a3b8' },
                            grid: { color: 'rgba(51,65,85,0.3)' }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
