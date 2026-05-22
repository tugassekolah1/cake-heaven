<x-guest-layout>
    <div class="max-w-2xl mx-auto py-10 px-4 text-center">
        <h1 class="text-3xl font-bold text-green-600 mb-4">Pesanan Berhasil! 🎉</h1>
        <p class="mb-6">Terima kasih, <strong>{{ $order->customer_name }}</strong>!</p>

        <div class="bg-white shadow rounded p-6 text-left">
            <h2 class="text-xl font-semibold mb-4">Detail Pesanan #{{ $order->id }}</h2>
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th>Kue</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-b">
                            <td class="py-1">{{ config('products.list')[$item->product_code]['name'] ?? $item->product_code }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->price,0,',','.') }}</td>
                            <td>Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-right mt-4 font-bold text-lg">
                Total: Rp {{ number_format($order->total_price,0,',','.') }}
            </div>
        </div>

        <a href="{{ route('landing') }}" class="inline-block mt-6 text-blue-600 underline">Kembali ke Beranda</a>
    </div>
</x-guest-layout>