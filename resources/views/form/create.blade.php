<x-app-layout>
    <div class="min-h-screen bg-gray-50 pt-24">
        <div class="container mx-auto px-6 py-12 max-w-5xl relative z-10">
            <div class="text-center mb-16">
                <h1 class="text-6xl font-black text-black mb-6">Pesan Produk</h1>
            </div>

            <div class="bg-white shadow-xl rounded-3xl p-10 border border-gray-200">
                @if ($errors->any())
                    <div class="mb-8 bg-red-50 border border-red-300 rounded-2xl p-6">
                        <h3 class="text-red-600 font-bold text-lg mb-3">Terjadi Kesalahan:</h3>
                        <ul class="list-disc pl-6 text-red-500 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('form.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="barang_id" value="{{ $barang->id }}">
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                    <!-- GAMBAR PRODUK -->
                    <div class="flex flex-col items-center mb-10">
                        <div class="w-56 h-56 rounded-3xl overflow-hidden shadow-lg border border-gray-200 bg-gray-50">
                            <img src="{{ asset('storage/' . $barang->gambar) }}" 
                                 alt="{{ $barang->nama }}" 
                                 class="w-full h-full object-cover">
                        </div>
                        <p class="mt-4 text-gray-600 text-sm italic">Gambar Produk</p>
                    </div>

                    <!-- GRID 2 KOLOM -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <!-- Nama Buku -->
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Nama Buku</label>
                            <input type="text" name="nama_buku" value="{{ $barang->nama }}" readonly
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-black focus:outline-none">
                        </div>

                        <!-- Nama Peminjam -->
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Nama Peminjam</label>
                            <input type="text" name="nama_peminjam" value="{{ auth()->user()->name }}" readonly
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-black focus:outline-none">
                        </div>

                        <!-- Jumlah Buku -->
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Jumlah Buku</label>
                            <input type="number" name="jumlah_buku" placeholder="Sisa stok {{ $barang->stok }}" min="1"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50">
                        </div>

                        <!-- Status Buku -->
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Status Buku</label>
                            <input type="text" name="status_buku" value="{{ $barang->status }}" readonly
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-black focus:outline-none">
                        </div>

                        <!-- Tanggal Pinjam -->
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50">
                        </div>

                        <!-- Tanggal Kembali -->
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50">
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex flex-col sm:flex-row gap-6 pt-8">
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-black to-gray-700 text-white px-8 py-5 rounded-2xl font-bold text-lg hover:from-gray-900 hover:to-black transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                            PESAN
                        </button>
                        <a href="{{ route('dashboard') }}"
                            class="flex-1 text-center bg-gray-100 border border-gray-300 text-black px-8 py-5 rounded-2xl font-bold text-lg hover:bg-gray-200 transition-all duration-300">
                            CANCEL
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
