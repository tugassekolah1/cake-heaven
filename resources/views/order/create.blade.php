<x-guest-layout>
    <div class="max-w-lg mx-auto mt-10 p-6 bg-white shadow rounded">
        <h2 class="text-2xl font-bold mb-4">Form Pemesanan</h2>
        @if ($errors->any())
            <div class="mb-4 text-red-600">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('order.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block">Nama</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full border p-2 rounded">
            </div>
            <div class="mb-4">
                <label class="block">Email</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}" required class="w-full border p-2 rounded">
            </div>
            <div class="mb-4">
                <label class="block">Produk</label>
                <select name="product_code" required class="w-full border p-2 rounded">
                    <option value="">-- Pilih --</option>
                    @foreach($products as $code => $product)
                        <option value="{{ $code }}" {{ old('product_code') == $code ? 'selected' : '' }}>
                            {{ $product['name'] }} - Rp {{ number_format($product['price'],0,',','.') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block">Jumlah</label>
                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required class="w-full border p-2 rounded">
            </div>
            <div class="mb-4">
                <label class="block">Catatan (opsional)</label>
                <textarea name="customer_notes" rows="2" class="w-full border p-2 rounded">{{ old('customer_notes') }}</textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Pesan Sekarang</button>
        </form>
    </div>
</x-guest-layout>