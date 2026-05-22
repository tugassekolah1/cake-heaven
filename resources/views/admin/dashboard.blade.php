<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Admin CakeHeaven') }}
            </h2>
            <a href="/admin" class="bg-pink-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-lg shadow-pink-200 hover:bg-pink-700 transition">
                kelola produk
            </a>
        </div>
    </x-slot>

    <div class="py-6 m-4 space-y-8">
        {{-- 1. STATISTIK UTAMA --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Pesanan Hari Ini</h3>
                <p class="text-3xl font-black text-gray-800">{{ $todayOrdersCount ?? 0 }}</p>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Pendapatan Hari Ini</h3>
                <p class="text-2xl font-black text-pink-600">Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Minggu Ini</h3>
                <p class="text-2xl font-black text-gray-800">Rp {{ number_format($weekRevenue ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Bulan Ini</h3>
                <p class="text-2xl font-black text-gray-800">Rp {{ number_format($monthRevenue ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- 2. TABEL PRODUK (LIVE DATABASE) --}}
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-black text-gray-800 mb-4">Daftar Produk & Harga</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-gray-400 text-xs uppercase">
                            <th class="p-3">Produk</th>
                            <th class="p-3">Harga</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $p)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 flex items-center gap-3">
                                @if($p->image)
                                    <img src="{{ asset('storage/'.$p->image) }}" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                    <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center text-[10px]">No Image</div>
                                @endif
                                <span class="font-bold text-gray-700">{{ $p->name }}</span>
                            </td>
                            <td class="p-3 font-semibold">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                            <td class="p-3">
                                <span class="text-green-500 text-xs font-bold italic">● Live</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="p-3 text-center text-gray-400">Belum ada produk di database.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

       {{-- 3. PESANAN TERBARU --}}
<div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
    <h3 class="text-lg font-black text-gray-800 mb-4">10 Pesanan Terbaru</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="border-b text-gray-400 uppercase text-[10px] tracking-widest">
                    <th class="p-3">Customer & Kontak</th>
                    <th class="p-3">Item</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Tanggal</th>
                   
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr class="border-b hover:bg-gray-50 transition">
                    {{-- 1. CUSTOMER, WHATSAPP, & EMAIL (DITUMPUK) --}}
                    <td class="p-3">
                        <div class="flex flex-col space-y-1">
                            <span class="font-bold text-gray-800 text-sm leading-none text-[20px]">{{ $order->customer_name }}</span>
                            <div class="flex items-center gap-1 text-[20px] text-blue-500 lowercase italic">
                                <span>📱 {{ $order->customer_email ?? 'n/a' }}</span>
                            </div>
                            <span class="text-[20px] truncate text-red-700  max-w-[180px]" title="{{ $order->customer_address }}">
                                📍 {{ Str::limit($order->customer_notes, 25) }}
                            </span>
                        </div>
                    </td>

                    {{-- 2. ITEM --}}
                    <td class="p-3">
                        <div class="text-[11px] text-gray-600">
                            @foreach($order->items as $item)
                                <div class="flex justify-between gap-3 border-b border-gray-50 last:border-0 py-0.5">
                                    <span>{{ $item->product->name ?? 'Kue' }}</span>
                                    <span class="font-bold text-gray-800">x{{ $item->quantity }}</span>
                                </div>
                            @endforeach
                        </div>
                    </td>

                    {{-- 3. TOTAL --}}
                    <td class="p-3 font-black text-gray-800 text-sm whitespace-nowrap">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>

                    {{-- 4. STATUS DROPDOWN --}}
                    <td class="p-3">
                        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="admin_notes" value="{{ $order->admin_notes }}">
                            <select name="status" onchange="this.form.submit()" 
                                class="text-[10px] font-bold border-2 rounded-full px-3 py-1 cursor-pointer transition-all focus:ring-0
                                @if($order->status == 'pending') bg-yellow-50 text-yellow-600 border-yellow-200
                                @elseif($order->status == 'processing') bg-blue-50 text-blue-600 border-blue-200
                                @elseif($order->status == 'completed') bg-green-50 text-green-600 border-green-200
                                @else bg-red-50 text-red-600 border-red-200 @endif">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>PENDING</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>PROCESS</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>DONE</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>CANCEL</option>
                            </select>
                        </form>
                    </td>

                    {{-- 5. TANGGAL --}}
                    <td class="p-3 text-[10px] text-gray-400 whitespace-nowrap">
                        <div class="font-bold text-gray-600">{{ $order->created_at->format('d M Y') }}</div>
                        <div class="text-[9px]">{{ $order->created_at->format('H:i') }} WIB</div>
                    </td>

                    
                   
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-10 text-center text-gray-400 italic">
                        Belum ada pesanan masuk. Semangat rekapnya, De! 🍰
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
    </div>
</x-app-layout>