<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight print:hidden border-none shadow-none">
            {{ __('Laporan Stok & Nilai Aset') }}
        </h2>
    </x-slot>

    <!-- CSS Khusus Cetak (Print Friendly) - Overriding Dark Mode -->
    <style>
        @media print {
            body, html { background: white !important; color: black !important; }
            .print\:hidden { display: none !important; }
            * { text-shadow: none !important; box-shadow: none !important; }
            
            nav, header, footer { display: none !important; }
            .min-h-screen { background: white !important; }
            main { padding: 0 !important; margin: 0 !important; }
            
            .bg-white, .bg-slate-800, .bg-\[\#1e293b\] { background-color: transparent !important; border: none !important; color: black !important; }
            .text-white, .text-gray-900, .text-gray-800, .text-gray-700, .text-gray-500 { color: black !important; }
            
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ccc !important; padding: 8px; color: black !important; }
            th { background-color: #f8f9fa !important; font-weight: bold !important; -webkit-print-color-adjust: exact; }
            
            /* Tampilkan blok elemen untuk print */
            .print\:block { display: block !important; }
            .print\:text-black { color: black !important; }
            
            @page { margin: 1.5cm; size: auto; }
        }
    </style>

    <div class="py-12 px-4 print:p-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 print:w-full print:max-w-none print:m-0">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg print:shadow-none print:bg-transparent">
                <div class="p-6 text-gray-900 print:text-black">
                    
                    <!-- Header Laporan Khusus Tampil Saat Di-Print -->
                    <div class="hidden print:block text-center mb-6">
                        <h1 class="text-2xl font-bold text-black border-b-2 border-black pb-2 uppercase tracking-wide">Laporan Stok & Nilai Aset Inventaris</h1>
                        <p class="text-sm mt-2 text-gray-700">Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }}</p>
                    </div>

                    <!-- Panel Manajerial & Filter (Akan disembunyikan waktu di-print) -->
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0 print:hidden">
                        <h3 class="text-lg font-bold">Ringkasan Laporan</h3>
                        
                        <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
                            <select name="category_id" class="shadow border border-gray-300 rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">-- Semua Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-primary">
                                Filter Data
                            </button>
                            <!-- Tombol JavaScript Print -->
                            <button type="button" onclick="window.print()" class="btn-success gap-2">
                                🖨️ Cetak PDF / Lembar Baru
                            </button>
                        </form>
                    </div>

                    <!-- Tabel Utama -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 print:border-black">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider print:px-2">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider print:px-2">SKU</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider print:px-2">Barang</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider print:px-2">Kategori</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider print:px-2">Sisa Qty</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider print:px-2">Harga / Unit</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider print:px-2">Akumulasi Aset</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($items as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm print:px-2">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold print:px-2">{{ $item->sku }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm print:px-2">{{ $item->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm print:px-2">{{ $item->category->name ?? '-' }}</td>
                                        
                                        <!-- Highlight merah gawat jika barang habis -->
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-bold {{ $item->quantity <= 0 ? 'text-red-500 print:text-black' : '' }} print:px-2">
                                            {{ $item->quantity }} {{ $item->unit }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right print:px-2">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold text-gray-900 print:text-black print:px-2">
                                            Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">Tidak ada data untuk kategori / laporan ini.</td>
                                    </tr>
                                @endforelse
                                
                                <!-- Baris Total Nilai Seluruh Keseluruhan -->
                                @if($items->count() > 0)
                                    <tr class="bg-gray-100 print:bg-gray-100 border-t-4 border-double border-gray-400 print:border-black">
                                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm font-bold text-right uppercase text-gray-700 print:text-black">Grand Total Aset Inventaris :</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-right text-emerald-600 print:text-black">
                                            Rp {{ number_format($grandTotalAsset, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 text-center text-gray-500 text-xs hidden print:block">
                -- Dokumen Laporan Sistem Inventaris - Dicetak Internal --
            </div>
            
        </div>
    </div>
</x-app-layout>
