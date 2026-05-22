<x-guest-layout>
    {{-- Global State Alpine.js --}}
    <div class="bg-white min-h-screen w-full overflow-x-hidden font-sans text-gray-900" 
         x-data="{ 
            showToast: false, 
            toastMessage: '', 
            cartOpen: false, 
            cartCount: 0,
            init() {
                this.updateCartCount();
            },
            async updateCartCount() {
                const res = await fetch('{{ route('cart.data') }}');
                if(res.ok) {
                    const data = await res.json();
                    this.cartCount = Object.keys(data.items || {}).length;
                }
            }
         }">

        {{-- 1. NAVBAR (Sticky & Glassmorphism) --}}
        <nav class="fixed top-0 z-40 w-full bg-white/80 backdrop-blur-md border-b border-gray-100">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-12 h-20 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-3xl">🍰</span>
                    <span class="text-2xl font-black tracking-tighter text-gray-800">CAKE<span class="text-pink-600">HEAVEN</span></span>
                </div>
                <div class="hidden md:flex items-center gap-8 font-semibold text-gray-600">
                    <a href="#" class="hover:text-pink-600 transition">Home</a>
                    <a href="#produk" class="hover:text-pink-600 transition">Menu</a>
                    <a href="#about" class="hover:text-pink-600 transition">Story</a>
                </div>
                <div class="flex items-center gap-4">
                    {{-- Ikon Keranjang Nav --}}
                    <button @click="cartOpen = !cartOpen" class="relative p-2 hover:bg-gray-100 rounded-full transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span x-show="cartCount > 0" x-text="cartCount" class="absolute top-0 right-0 bg-pink-600 text-white text-[10px] font-bold h-5 w-5 flex items-center justify-center rounded-full border-2 border-white"></span>
                    </button>
                </div>
            </div>
        </nav>

        {{-- 2. HERO SECTION (Full Width Impact) --}}
        <header class="relative w-full bg-pink-50 py-20 lg:py-32 overflow-hidden">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-12 flex flex-col lg:flex-row items-center gap-16">
                <div class="w-full lg:w-1/2 space-y-8 text-center lg:text-left z-10">
                    <h1 class="text-5xl lg:text-7xl font-black text-gray-900 leading-[1.1]">
                        Bikin Harimu <br> <span class="text-pink-600 italic underline decoration-pink-200">Lebih Manis.</span>
                    </h1>
                    <p class="text-gray-600 text-xl max-w-lg mx-auto lg:mx-0">
                        Pastry premium yang dipanggang dengan cinta. Tanpa bahan pengawet, 100% rasa otentik yang bikin nagih.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="#produk" class="px-10 py-4 bg-gray-900 text-white rounded-2xl font-bold hover:bg-black transition shadow-xl shadow-gray-200">Order Sekarang</a>
                        <a href="#about" class="px-10 py-4 bg-white text-gray-900 border border-gray-200 rounded-2xl font-bold hover:bg-gray-50 transition">Tentang Kami</a>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 relative flex justify-center">
                    <div class="absolute inset-0 bg-pink-200 rounded-full filter blur-[100px] opacity-40 animate-pulse"></div>
                    <img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcSno7osTswTSb7nGrLf42HuTdmfWmMb4IgrXyXz63NUXBOGzvTZl-Zj1pG-jTD_QOv6RFm5zVTsjw_7MHI" 
                         alt="Main Cake" class="relative z-10 w-full max-w-md rounded-[3rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.2)] rotate-3 hover:rotate-0 transition duration-700">
                </div>
            </div>
        </header>

        {{-- 3. PRODUCT GRID SECTION (Sudah Connect Database) --}}
<section id="produk" class="w-full py-24 bg-white">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div>
                <h2 class="text-4xl font-black text-gray-900">Menu Andalan Kami</h2>
                <p class="text-gray-500 mt-2">Pilih favoritmu dan rasakan keajaibannya.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
            {{-- LOOPING DARI DATABASE MODEL PRODUCT --}}
            @foreach(\App\Models\Product::all() as $product)
                <div class="group bg-white rounded-[2.5rem] border border-gray-100 p-4 hover:shadow-[0_30px_60px_-15px_rgba(0,0,0,0.1)] transition-all duration-500">
                    
                    {{-- Image (Arahkan ke folder storage hasil upload Filament) --}}
                    <div class="relative h-72 w-full mb-6 overflow-hidden rounded-[2rem]">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/600x400?text=No+Image' }}" 
                             class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/90 backdrop-blur-md px-4 py-2 rounded-2xl text-xs font-black uppercase tracking-widest text-pink-600 shadow-sm">Premium</span>
                        </div>
                    </div>

                    {{-- Info --}}
                    <div class="px-2 pb-2">
                        <h3 class="text-xl font-bold text-gray-800 mb-1 group-hover:text-pink-600 transition">{{ $product->name }}</h3>
                        <div class="flex items-center gap-1 text-yellow-400 text-sm mb-4">
                            ★★★★★ <span class="text-gray-400 font-medium ml-1">(4.9)</span>
                        </div>
                        <p class="text-2xl font-black text-gray-900 mb-6">Rp {{ number_format($product->price,0,',','.') }}</p>
                        
                        <div class="grid grid-cols-5 gap-2">
                            {{-- Gunakan ID atau Code dari database untuk Cart --}}
                            <form action="{{ route('checkout.direct', $product->id) }}" method="POST" class="col-span-4">
                                @csrf
                                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-2xl transition-all shadow-lg shadow-orange-100 flex items-center justify-center gap-2">
                                    ⚡ <span class="text-sm">Beli Sekarang</span>
                                </button>
                            </form>
                            
                            {{-- Tombol Add to Cart --}}
                           <button @click="
    fetch('{{ route('cart.add', $product->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ quantity: 1 }) {{-- Kirim quantity minimal 1 --}}
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            toastMessage = '{{ $product->name }} masuk keranjang!';
            showToast = true;
            $dispatch('cart-updated'); {{-- Biar angka di icon keranjang berubah --}}
            setTimeout(() => showToast = false, 3000);
        } else {
            alert('Gagal nambahin kue: ' + (data.message || 'Error unknown'));
        }
    })
    .catch(err => console.error('Waduh error:', err))"
    class="col-span-1 bg-gray-50 hover:bg-pink-50 hover:text-pink-600 text-gray-400 rounded-2xl transition-all flex items-center justify-center p-3">
    
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

        {{-- 4. FOOTER --}}
        <footer id="about" class="w-full bg-gray-900 text-gray-400 py-20">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-12 grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-gray-800 pb-12">
                <div class="col-span-1 md:col-span-2 space-y-6">
                    <div class="flex items-center gap-2">
                        <span class="text-3xl text-white">🍰</span>
                        <span class="text-2xl font-black tracking-tighter text-white">CAKE<span class="text-pink-500">HEAVEN</span></span>
                    </div>
                    <p class="max-w-sm">Rumah produksi kue premium dengan standar kualitas hotel bintang lima, kini hadir untuk setiap momen spesialmu di rumah.</p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6">Explore</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="#" class="hover:text-pink-500 transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-pink-500 transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-pink-500 transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6">Contact</h4>
                    <ul class="space-y-4 text-sm font-mono leading-relaxed">
                        <li>📍 Jakarta, Indonesia</li>
                        <li>📞 +62 812-3456-7890</li>
                        <li>✉️ hello@cakeheaven.com</li>
                    </ul>
                </div>
            </div>
            <div class="max-w-[1440px] mx-auto px-6 lg:px-12 pt-8 text-center text-xs tracking-widest uppercase">
                &copy; 2026 CAKEHEAVEN. ALL RIGHTS RESERVED.
            </div>
        </footer>

        {{-- FLOATING CART MODAL (Posisi Aman) --}}
        <div class="fixed bottom-10 right-6 lg:right-12 z-50">
            <button @click="cartOpen = !cartOpen" 
                    class="bg-pink-600 text-white p-5 rounded-[2rem] shadow-[0_20px_50px_rgba(219,39,119,0.3)] hover:scale-110 active:scale-95 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </button>

            <div x-data="{ items: [], total: 0, loading: false }" 
                 x-show="cartOpen" @click.away="cartOpen = false"
                 @cart-updated.window="updateCartCount(); if(cartOpen) $dispatch('load-cart');"
                 @load-cart.window="
                    loading = true;
                    fetch('{{ route('cart.data') }}').then(r => r.json()).then(d => {
                        items = d.items; total = d.total; loading = false;
                    });
                 "
                 x-init="$watch('cartOpen', v => v && $dispatch('load-cart'))"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-10"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="absolute bottom-24 right-0 w-[90vw] sm:w-[400px] bg-white rounded-[2.5rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.25)] border border-gray-100 p-8"
                 style="display: none;">
                
                <h3 class="text-2xl font-black mb-6">Keranjang Lu 🛒</h3>
                <div x-show="loading" class="py-10 text-center text-gray-400">Loading...</div>
                
                <div class="max-h-72 overflow-y-auto space-y-4 mb-6 pr-2">
                    <template x-for="(item, code) in items" :key="code">
    <div class="flex items-center justify-between gap-4 bg-gray-50 p-4 rounded-2xl mb-3 shadow-sm">
        <div class="flex-1">
            <p x-text="item.name" class="font-black text-gray-800 text-sm"></p>
            <p class="text-[10px] text-pink-500 font-bold" x-text="'Rp ' + Number(item.price).toLocaleString('id-ID')"></p>
        </div>

        {{-- KONTROL JUMLAH (Biar nggak langsung hapus semua) --}}
        <div class="flex items-center bg-white rounded-xl border border-gray-100 p-1 shadow-sm">
            {{-- Tombol Kurang (-) --}}
            <button @click="
                let newQty = parseInt(item.quantity) - 1;
                if (newQty > 0) {
                    fetch(`/cart/update/${code}`, { 
                        method: 'PATCH', 
                        headers: { 
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ quantity: newQty })
                    }).then(() => $dispatch('cart-updated'));
                } else {
                    // Kalau sisa 1 dikurangi lagi, baru konfirmasi hapus
                    if(confirm('Hapus item ini?')) {
                        fetch(`/cart/remove/${code}`, { 
                            method: 'DELETE', 
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } 
                        }).then(() => $dispatch('cart-updated'));
                    }
                }
            " class="w-8 h-8 flex items-center justify-center hover:bg-gray-50 text-gray-500 font-bold">-</button>

            {{-- Angka Jumlah --}}
            <span class="px-3 text-xs font-black text-gray-800" x-text="item.quantity"></span>

            {{-- Tombol Tambah (+) --}}
            <button @click="
                let newQty = parseInt(item.quantity) + 1;
                fetch(`/cart/update/${code}`, { 
                    method: 'PATCH', 
                    headers: { 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ quantity: newQty })
                }).then(() => $dispatch('cart-updated'));
            " class="w-8 h-8 flex items-center justify-center hover:bg-gray-50 text-gray-500 font-bold">+</button>
        </div>
    </div>
</template>
                </div>

                <div class="border-t pt-6">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-gray-400 font-bold">Total</span>
                        <span class="text-2xl font-black text-pink-600" x-text="'Rp ' + total.toLocaleString('id-ID')"></span>
                    </div>
                    <a href="{{ route('cart.show') }}" class="block w-full bg-gray-900 text-white text-center py-4 rounded-2xl font-bold hover:bg-black transition">Checkout Sekarang</a>
                </div>
            </div>
        </div>

        {{-- Toast --}}
        <div x-show="showToast" x-transition class="fixed top-5 left-1/2 -translate-x-1/2 z-[60]" style="display:none">
            <div class="bg-gray-900 text-white px-6 py-3 rounded-2xl shadow-2xl flex items-center gap-3">
                <span class="text-pink-500 font-bold">✨</span>
                <span x-text="toastMessage" class="text-sm font-bold"></span>
            </div>
        </div>

    </div>
</x-guest-layout>