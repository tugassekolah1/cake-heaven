<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create()
    {
        $products = config('products.list');
        return view('order.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_email' => 'required|email',
            'product_code'   => 'required|string|in:'.implode(',', array_keys(config('products.list'))),
            'quantity'       => 'required|integer|min:1',
            'customer_notes' => 'nullable|string',
        ]);

        $product = config('products.list')[$validated['product_code']];
        $total = $product['price'] * $validated['quantity'];

        Order::create([
            'customer_name'  => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'product_code'   => $validated['product_code'],
            'quantity'       => $validated['quantity'],
            'total_price'    => $total,
            'customer_notes' => $validated['customer_notes'] ?? null,
            'status'         => 'pending',
        ]);

        return redirect()->route('order.success');
    }

    public function success()
    {
        return view('order.success');
    }
}