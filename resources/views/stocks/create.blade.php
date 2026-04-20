<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Input Transaksi Stok') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('stocks.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="item_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Barang *</label>
                            <select name="item_id" id="item_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('item_id') border-red-500 @enderror" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->sku }} - {{ $item->name }} (Satuan: {{ $item->unit }})
                                    </option>
                                @endforeach
                            </select>
                            @error('item_id')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <!-- Tipe Transaksi -->
                            <div>
                                <label for="type" class="block text-gray-700 text-sm font-bold mb-2">Jenis Transaksi *</label>
                                <select name="type" id="type" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('type') border-red-500 @enderror" required>
                                    <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Masuk (Restock)</option>
                                    <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Keluar (Digunakan/Terjual)</option>
                                </select>
                                @error('type')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Jumlah / Quantity -->
                            <div>
                                <label for="quantity" class="block text-gray-700 text-sm font-bold mb-2">Jumlah *</label>
                                <input type="number" name="quantity" id="quantity" min="1" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('quantity') border-red-500 @enderror" value="{{ old('quantity', 1) }}" required>
                                @error('quantity')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="note" class="block text-gray-700 text-sm font-bold mb-2">Catatan (Opsional)</label>
                            <textarea name="note" id="note" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('note') border-red-500 @enderror" placeholder="Contoh: Barang rusak, Retur, Menambah stok gudang A">{{ old('note') }}</textarea>
                            @error('note')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Simpan Transaksi
                            </button>
                            <a href="{{ route('stocks.index') }}" class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-gray-800">
                                Kembali
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
