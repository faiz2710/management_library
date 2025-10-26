<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-900 text-gray-100">

<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Tabel Daftar Produk --}}
            <div class="bg-gray-800 shadow-lg rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-800 text-green-100 p-3 rounded mb-4 text-center">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border border-gray-700 rounded-lg overflow-hidden">
                    <thead>
                        <tr class="bg-gray-700 text-center text-gray-100">
                            <th class="border border-gray-700 p-2">ID</th>
                            <th class="border border-gray-700 p-2">Nama</th>
                            <th class="border border-gray-700 p-2">Stok</th>
                            <th class="border border-gray-700 p-2">Status</th>
                            <th class="border border-gray-700 p-2">Deskripsi</th>
                            <th class="border border-gray-700 p-2">Gambar</th>
                            <th class="border border-gray-700 p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barang as $p)
                            <tr class="text-center hover:bg-gray-700 transition">
                                <td class="border border-gray-700 p-2">{{ $p->id }}</td>
                                <td class="border border-gray-700 p-2">{{ $p->nama }}</td>
                                <td class="border border-gray-700 p-2">{{ $p->stok }}</td>
                                <td class="border border-gray-700 p-2">{{ ucfirst($p->status) }}</td>
                                <td class="border border-gray-700 p-2 text-gray-300">{{ $p->deskripsi }}</td>
                                <td class="border border-gray-700 p-2">
                                    @if($p->gambar)
                                        <img src="{{ asset($p->gambar) }}" alt="gambar" class="h-16 mx-auto rounded-md shadow">
                                    @else
                                        <span class="text-gray-500">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td class="border border-gray-700 p-2">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('peminjam.edit', $p->id) }}"
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                            Edit
                                        </a>

                                        <form action="{{ route('peminjam.destroy', $p->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin mau dihapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-gray-400 p-4">Belum ada produk</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
