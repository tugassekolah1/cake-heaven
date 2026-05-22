<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\Cart;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // TAMPILAN HALAMAN CHECKOUT (Satu fungsi saja!)
    public function form()
    {
        $cart = new Cart();
        
        // Prioritas: Kalau ada 'direct_checkout', tampilkan itu. 
        // Kalau nggak ada, tampilkan isi keranjang normal.
        if (session()->has('direct_checkout')) {
            $items = session()->get('direct_checkout');
            $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        } else {
            $items = $cart->all();
            $total = $cart->total();
        }

        if (empty($items)) {
            return redirect()->route('landing')->with('error', 'Keranjang Anda kosong.');
        }

        return view('checkout', compact('items', 'total'));
    }

    // LOGIKA BELI SEKARANG (Tanpa menghapus isi keranjang lama)
   public function direct($id) // Ganti parameter jadi $id
{
    // Cari di database, kalau gak ada otomatis 404
    $product = \App\Models\Product::findOrFail($id); 
    
    // Simpan ke session sementara
    session()->put('direct_checkout', [
        $product->id => [ // Pakai ID sebagai key
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
        ]
    ]);

    return redirect()->route('checkout.form');
}

    // PROSES SIMPAN ORDER KE DATABASE
    public function process(Request $request)
    {
        $cart = new Cart();
        
        // Cek lagi sumber datanya dari mana
        if (session()->has('direct_checkout')) {
            $items = session()->get('direct_checkout');
            $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        } else {
            $items = $cart->all();
            $total = $cart->total();
        }

        if (empty($items)) {
            return redirect()->route('landing')->with('error', 'Gagal memproses order.');
        }

        $validated = $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_email' => 'required|int',
            'customer_notes' => 'nullable|string',
        ]);

        // Simpan ke tabel orders
        $order = Order::create([
            'customer_name'  => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_notes' => $validated['customer_notes'] ?? null,
            'status'         => 'pending',
            'total_price'    => $total,
        ]);

        // Simpan tiap item
        foreach ($items as $code => $item) {
            OrderItem::create([
                'order_id'    => $order->id,
                'product_code'=> $code,
                'quantity'    => $item['quantity'],
                'price'       => $item['price'],
                'subtotal'    => $item['price'] * $item['quantity'],
            ]);
        }

        // BERSIHKAN SESUAI JALURNYA
        if (session()->has('direct_checkout')) {
            session()->forget('direct_checkout'); // Hapus titipan beli sekarang
            // Keranjang utama ($cart) JANGAN diclear biar tetep ada isinya pas user balik
        } else {
            $cart->clear(); // Baru diclear kalau emang checkout-nya dari keranjang
        }

        return redirect()->route('order.success', $order);
    }
}