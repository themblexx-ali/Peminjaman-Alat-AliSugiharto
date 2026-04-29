<form action="{{ route('admin.alat.update', $alat->id) }}" method="POST">
    @csrf
    @method('PUT') <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Alat</label>
        <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}"
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus: shadow-outline"
            required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
        <select name="kategori_id"
            class="shadow border rounded w-full py-2 px-3text-gray-700 leading-tight focus: outline-none focus: shadow-outline">
            @foreach ($kategoris as $k)
            <option value="{{ $k->id }}" {{ $alat->kategori_id=$k->id? 'selected': ''}}>
                {{ $k->nama_kategori }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Stok</label>
        <input type="number" name="stok" value="{{ $alat->stok }}"
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus: shadow-outline"
            required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Gambar</label>
        <input type="file" name="gambar" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus: shadow-outline">
    </div>
    <div class="flex items-center justify-between mt-6">
        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus: outline-none focus: shadow-outline">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.dashboard') }}"
            class="inline-block align-baseline font-bold text-smtext-gray-500 hover: text-gray-800">
            Batal
        </a>
    </div>
</form>