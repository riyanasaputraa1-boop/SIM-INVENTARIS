<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kategori</label>
                        <p class="text-gray-900 border-b pb-2">{{ $category->name }}</p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                        <p class="text-gray-900 border-b pb-2">{{ $category->description ?? 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Kembali
                        </a>
                        <a href="{{ route('categories.edit', $category->id) }}" class="inline-block align-baseline font-bold text-sm text-indigo-600 hover:text-indigo-800">
                            Edit Kategori
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
