<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // SEMUA KODE HARUS DI DALAM FUNCTION!
    public function add(Request $request, $id)
    {
        // 1. Cari Produknya
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk nggak ketemu, De!'
            ], 404);
        }

        // 2. Ambil data keranjang dari Session
        $cart = session()->get('cart', []);

        // 3. Logika Tambah Item
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        // 4. Simpan balik ke Session
        session()->put('cart', $cart);

        // 5. Kirim Respon JSON (WAJIB buat Alpine.js)
        return response()->json([
            'success' => true,
            'message' => $product->name . ' masuk keranjang!',
            'cart_count' => count($cart)
        ]);
    }
// Fungsi untuk nampilin halaman keranjang belanja
public function show()
{
    // 1. Ambil data keranjang dari session
    $cart = session()->get('cart', []);
    
    // 2. Hitung total harga biar nggak ribet di Blade
    $total = 0;
    foreach($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // 3. Lempar ke file view 'cart' (pastikan lu punya resources/views/cart.blade.php)
    return view('cart', compact('cart', 'total'));
}
    // Fungsi data buat Alpine.js update angka di icon keranjang
    public function data()
    {
        $cart = session()->get('cart', []);
        return response()->json([
            'count' => count($cart),
            'items' => $cart
        ]);
    }
}