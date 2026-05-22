<x-guest-layout>
    <div class="max-w-3xl mx-auto py-10 px-4">
        <h1 class="text-3xl font-bold mb-6">Checkout</h1>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        {{-- Ringkasan Pesanan (readonly) --}}
        <div class="bg-white shadow rounded p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h2>
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th>Kue</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $code => $item)
                        <tr class="border-b">
                            <td class="py-2">{{ $item['name'] }}</td>
                            <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-right mt-4 text-xl font-bold">
                Total: Rp {{ number_format($total,0,',','.') }}
            </div>
        </div>

        {{-- Form Data Diri --}}
        <div class="bg-white shadow rounded p-6">
            <h2 class="text-xl font-semibold mb-4">Data Pemesan</h2>
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium">Nama</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full border p-2 rounded mt-1">
                    @error('customer_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Nomor hp</label>
                    <input type="number" name="customer_email" value="{{ old('customer_email') }}" required class="w-full border p-2 rounded mt-1">
                    @error('customer_email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Alamat</label>
                    <textarea name="customer_notes" rows="2" class="w-full border p-2 rounded mt-1">{{ old('customer_notes') }}</textarea>
                </div>
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    Proses Pesanan
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>