<x-app-layout>
    <div class="max-w-7xl mx-auto mt-12 sm:px-6 lg:px-8 space-y-6">
        {{-- Daftar Pesanan --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 overflow-x-auto">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Daftar Pesanan</h2>

            <table class="w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-3">Pesanan</th>
                        <th class="px-6 py-3">peminjam</th>
                        <th class="px-6 py-3">tanggal pinjam</th>
                        <th class="px-6 py-3">tanggal kembali</th>
                        <th class="px-6 py-3">status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($pesanan as $z)
                        <tr class="hover:bg-gray-50 transition duration-300 ease-in-out">

                            {{-- PRODUK --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 text-sm">
                                    {{ $z->barang->nama ?? 'Produk tidak ditemukan' }}
                                </div>
                                <div class="text-gray-500 text-xs mt-1">
                                    {{ $z['jumlah_buku'] }} pcs •
                                </div>
                            </td>

                            {{-- PEMBELI --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 text-sm">
                                    {{ $z['nama_peminjam'] }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 text-sm">
                                    {{ $z['tanggal_pinjam'] }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 text-sm">
                                    {{ $z['tanggal_kembali'] }}
                                </div>
                            </td>
                            {{-- AKSI --}}
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('pesan.show', $z->id) }}"
                                    class="inline-block text-blue-600 hover:text-blue-800 font-medium text-sm">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500 text-sm">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <span class="text-4xl">📭</span>
                                    <p class="text-gray-500">Belum ada pesanan saat ini</p>
                                    <span class="text-gray-400 text-xs">
                                        Kamu akan melihat data pesanan muncul di sini setelah ada transaksi.
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>