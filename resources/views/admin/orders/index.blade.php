<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catatan Transaksi</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Catatan Customer</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
<tbody>
    @forelse($recentOrders as $order)
    <tr class="border-b hover:bg-gray-50 transition">
        {{-- 1. CUSTOMER & KONTAK (Email & WA Nongol di sini) --}}
        <td class="p-3">
            <div class="flex flex-col space-y-1">
                <span class="font-bold text-gray-800 text-sm">{{ $order->customer_name }}</span>
                <span class="text-[10px] text-pink-500 font-medium">📱 {{ $order->customer_whatsapp }}</span>
                <span class="text-[10px] text-blue-500 italic">📧 {{ $order->customer_email ?? 'n/a' }}</span>
                <span class="text-[9px] text-gray-400 truncate max-w-[150px]">📍 {{ Str::limit($order->customer_address, 20) }}</span>
            </div>
        </td>

        {{-- 2. DETAIL PRODUK (Gantiin kode config yang error tadi) --}}
        <td class="p-3">
            <div class="text-[11px] text-gray-600">
                @foreach($order->items as $item)
                    <div class="flex justify-between gap-2 border-b border-gray-50 last:border-0 py-0.5">
                        <span>{{ $item->product->name ?? 'Kue' }}</span>
                        <span class="font-bold text-gray-800">x{{ $item->quantity }}</span>
                    </div>
                @endforeach
            </div>
        </td>

        {{-- 3. TOTAL --}}
        <td class="p-3 font-black text-gray-800 text-sm">
            Rp {{ number_format($order->total_price, 0, ',', '.') }}
        </td>

        {{-- 4. DROPDOWN STATUS (YANG ILANG PASANG LAGI DI SINI) --}}
        <td class="p-3">
            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                @csrf @method('PUT')
                <input type="hidden" name="admin_notes" value="{{ $order->admin_notes }}">
                <select name="status" onchange="this.form.submit()" 
                    class="text-[10px] font-bold border-2 rounded-full px-2 py-1 cursor-pointer transition-all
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
        <td class="p-3 text-[10px] text-gray-400">
            <div class="font-bold text-gray-600">{{ $order->created_at->format('d M') }}</div>
            <div>{{ $order->created_at->format('H:i') }}</div>
        </td>

        {{-- 6. AKSI --}}
        <td class="p-3 text-center">
            <a href="{{ route('admin.orders.edit', $order) }}" class="p-1.5 bg-gray-100 hover:bg-pink-100 text-gray-400 hover:text-pink-600 rounded-lg transition">
                👁️
            </a>
        </td>
    </tr>
    @empty
    <tr><td colspan="6" class="p-10 text-center text-gray-400 italic">Data kosong, De!</td></tr>
    @endforelse
</tbody>
                </table>
                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>