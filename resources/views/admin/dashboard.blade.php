<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-blue-500 text-white p-6 rounded-lg shadow">
                    <h2 class="text-lg font-bold">Total Peminjam</h2>
                    <p class="text-3xl mt-2">{{ $users }}</p>
                </div>

                <div class="bg-green-500 text-white p-6 rounded-lg shadow">
                    <h2 class="text-lg font-bold">Total Barang Dipinjam</h2>
                    <p class="text-3xl mt-2">{{ $peminjamans }}</p>
                </div>

                <div class="bg-yellow-500 text-white p-6 rounded-lg shadow">
                    <h2 class="text-lg font-bold">Peminjaman Proses</h2>
                    <p class="text-3xl mt-2">{{ $proses }}</p>
                </div>

                <div class="bg-red-500 text-white p-6 rounded-lg shadow">
                    <h2 class="text-lg font-bold">Inventaris</h2>
                    <p class="text-3xl mt-2">{{ $alat }}</p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>