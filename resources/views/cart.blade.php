<x-guest-layout>
    {{-- Pakai !max-w-none buat maksa nembus kotak sempit Breeze kalau lu belum benerin layout induknya --}}
    <div class="w-full min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-20 !max-w-none">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ url('/') }}" class="bg-white p-2 rounded-full shadow-sm hover:bg-gray-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Keranjang Belanja 🛒</h1>
            </div>

            @if(session('success'))
                <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-xl mb-8 shadow-sm">
                    <p class="font-bold">Berhasil!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            @endif

            @if(count($cart) > 0)
                <div class="flex flex-col lg:flex-row gap-10">
                    
                    {{-- Daftar Produk (Kiri) --}}
                    <div class="lg:w-2/3">
                        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 overflow-hidden border border-gray-100">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-gray-50/50 border-b border-gray-100">
                                            <th class="p-6 text-gray-400 uppercase text-xs font-black tracking-widest">Produk</th>
                                            <th class="p-6 text-gray-400 uppercase text-xs font-black tracking-widest">Harga</th>
                                            <th class="p-6 text-gray-400 uppercase text-xs font-black tracking-widest">Jumlah</th>
                                            <th class="p-6 text-gray-400 uppercase text-xs font-black tracking-widest">Subtotal</th>
                                            <th class="p-6"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach($cart as $code => $item)
                                            <tr class="hover:bg-gray-50/30 transition">
                                                <td class="p-6">
                                                    <span class="font-bold text-gray-800 block text-lg">{{ $item['name'] }}</span>
                                                    <span class="text-xs text-gray-400 font-mono italic">#{{ $code }}</span>
                                                </td>
                                                <td class="p-6 font-medium text-gray-600">
                                                    Rp {{ number_format($item['price'],0,',','.') }}
                                                </td>
                                                <td class="p-6">
                                                    <form action="{{ route('cart.update', $code) }}" method="POST" class="flex items-center gap-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" 
                                                               class="w-16 border-2 border-gray-100 rounded-xl p-2 text-center font-bold focus:border-pink-500 focus:ring-0 transition">
                                                        <button type="submit" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition shadow-sm">
                                                            Update
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="p-6 font-black text-gray-900">
                                                    Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}
                                                </td>
                                                <td class="p-6 text-right">
                                                    {{-- TOMBOL HAPUS - GUE KASIH IKON SAMPAH BIAR GEDE --}}
                                                    <form action="{{ route('cart.remove', $code) }}" method="POST" onsubmit="return confirm('Yakin mau hapus kue ini? 😢')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-3 bg-red-50 text-red-500 rounded-2xl hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Ringkasan Belanja (Kanan) --}}
                    <div class="lg:w-1/3">
                        <div class="bg-white rounded-[2.5rem] shadow-xl p-8 border border-gray-100 sticky top-28">
                            <h2 class="text-xl font-black mb-6 text-gray-800">Ringkasan Pesanan</h2>
                            <div class="space-y-4 border-b pb-6 mb-6">
                                <div class="flex justify-between text-gray-500">
                                    <span>Total Item</span>
                                    <span class="font-bold text-gray-800">{{ count($cart) }} Jenis</span>
                                </div>
                                <div class="flex justify-between text-gray-500">
                                    <span>Pajak & Layanan</span>
                                    <span class="font-bold text-emerald-500 uppercase text-xs italic">Gratis</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-end mb-8">
                                <span class="text-gray-400 font-bold uppercase text-xs tracking-widest">Total Bayar</span>
                                <span class="text-3xl font-black text-pink-600">Rp {{ number_format($total,0,',','.') }}</span>
                            </div>
                            <a href="{{ route('checkout.form') }}" class="block w-full bg-gray-900 hover:bg-black text-white text-center py-5 rounded-[1.5rem] font-bold text-lg shadow-xl shadow-gray-200 transition-all active:scale-95">
                                Lanjut Pembayaran →
                            </a>
                        </div>
                    </div>
                </div>

            @else
                {{-- Tampilan Kosong --}}
                <div class="bg-white rounded-[3rem] shadow-xl p-20 text-center border border-dashed border-gray-200">
                    <div class="text-8xl mb-6">🫙</div>
                    <h2 class="text-2xl font-black text-gray-800 mb-2">Keranjang Lu Kosong Melompong!</h2>
                    <p class="text-gray-400 mb-8 max-w-sm mx-auto">Sepertinya lu belum milih kue enak buat hari ini. Yuk, balik lagi ke toko!</p>
                    <a href="{{ url('/') }}" class="inline-block bg-pink-600 text-white px-10 py-4 rounded-2xl font-bold shadow-lg shadow-pink-200 hover:bg-pink-700 transition">
                        Balik ke Toko 🍰
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-guest-layout>