<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User') }}
        </h2>
    </x-slot>

    <div class="py-12 no-print">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                    Tambah User
                </h3>

                <form action="{{ route('admin.user.store') }}" method="POST"
                    class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    @csrf

                    <input type="text" name="name" placeholder="Nama Lengkap" required
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                    <input type="email" name="email" placeholder="Email" required
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                    <input type="password" name="password" placeholder="Password" required
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                    <select name="role"
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="peminjam">Peminjam</option>
                        <option value="petugas">Petugas</option>
                        <option value="admin">Admin</option>
                    </select>

                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded-md text-sm transition">
                        Tambah User
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="py-12" id="printAll">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                    Data User
                </h3>

                <button onclick="printAll()" class="btn-blue mb-4">
                    Cetak Semua
                </button>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="th">Nama</th>
                            <th class="th">Email</th>
                            <th class="th">Role</th>
                            <th class="th no-print">Aksi</th>
                            <th class="th no-print">Cetak</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 text-sm">
                        @foreach($users as $u)
                        <tr>
                            <td class="td">{{ $u->name }}</td>
                            <td class="td">{{ $u->email }}</td>
                            <td class="td">{{ ucfirst($u->role) }}</td>

                            <td class="td no-print space-x-2">
                                <form action="{{ route('admin.user.destroy', $u->id) }}"
                                    method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Hapus User Ini?')"
                                        class="text-red-600 hover:text-red-900">
                                        Hapus
                                    </button>
                                </form>

                                <a href="{{ route('admin.user.edit', $u->id) }}"
                                    class="text-indigo-600 hover:text-indigo-900">
                                    Edit
                                </a>
                            </td>

                            <td class="td no-print">
                                <button onclick="printUser({{ $u->id }})"
                                    class="text-blue-600 hover:text-blue-900">
                                    Cetak
                                </button>

                                <div id="printArea-{{ $u->id }}" class="hidden">
                                    <h2>Invoice User</h2>
                                    <hr>
                                    <p><strong>Nama:</strong> {{ $u->name }}</p>
                                    <p><strong>Email:</strong> {{ $u->email }}</p>
                                    <p><strong>Role:</strong> {{ ucfirst($u->role) }}</p>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <script>
        function printUser(id) {
            let content = document.getElementById('printArea-' + id).innerHTML;

            let win = window.open('', '', 'width=800,height=600');
            win.document.write(`
                <html>
                    <head>
                        <title>Invoice</title>
                        <style>
                            body { font-family: Arial; padding: 20px; }
                            h2 { margin-bottom: 10px; }
                            p { margin: 5px 0; }
                        </style>
                    </head>
                    <body>
                        ${content}
                    </body>
                </html>
            `);

            win.document.close();
            win.print();
        }

        function printAll() {
            window.print();
        }
    </script>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</x-app-layout>