<form action="{{ route('admin.user.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Nama User
        </label>
        <input type="text" name="name" value="{{ $user->name }}"
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus: ring-indigo-500 text-sm"
            required autofocus>
    </div>
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Email
        </label>
        <input type="email" name="email" value="{{ $user->email }}"
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus: ring-indigo-500 text-sm"
            required autofocus>
    </div>
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Password
        </label>
        <input type="password" name="password" value="{{ $user->password }}"
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus: ring-indigo-500 text-sm"
            required autofocus>
    </div>
    <div class="mb-6">
        <select name="role"
            class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus: ring-indigo-500 text-sm">
            <option value="peminjam">Peminjam</option>
            <option value="petugas">Petugas</option>
            <option value="admin">Admin</option>
        </select>
        <div class="flex item-center gap-4">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md text-sm transition
                focus: outline-none focus: ring-2 focus: ring-offset-2 focus: ring-indigo-500">
                Update User
            </button>
            <a href="{{ route('admin.user') }}" class="text-sm text-gray-600 hover: text-gray-600 hover: text-gray-900 hover:underline">
                Batal
            </a>
        </div>
    </div>
</form>