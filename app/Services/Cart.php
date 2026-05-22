<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class Cart
{
    protected $items = [];

    public function __construct()
    {
        $this->items = Session::get('cart', []);
    }

    public function add($id)
{
    $product = \App\Models\Product::findOrFail($id);
    
    $cart = new Cart();
    $cart->add($product->id, $product->name, $product->price);

    return response()->json(['message' => 'Berhasil ditambah!']);
}

    public function update($productCode, $qty)
    {
        if (isset($this->items[$productCode])) {
            if ($qty <= 0) {
                $this->remove($productCode);
                return;
            }
            $this->items[$productCode]['quantity'] = $qty;
            $this->save();
        }
    }

    public function remove($productCode)
    {
        unset($this->items[$productCode]);
        $this->save();
    }

    public function all()
    {
        return $this->items;
    }

    public function total()
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function count()
    {
        return array_sum(array_column($this->items, 'quantity'));
    }

    public function clear()
    {
        Session::forget('cart');
    }

    protected function save()
    {
        Session::put('cart', $this->items);
    }
}