<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

  public function update(Request $request, Order $order)
{
    $validated = $request->validate([
        'status'      => 'required|in:pending,processing,completed,cancelled',
        'admin_notes' => 'nullable|string',
    ]);

    // Jika admin_notes dikirim (meskipun string kosong), tetap pakai; jika tidak ada, pertahankan lama
    if ($request->has('admin_notes')) {
        $validated['admin_notes'] = $request->admin_notes;
    } else {
        $validated['admin_notes'] = $order->admin_notes;
    }

    $order->update($validated);

    return redirect()->back()->with('success', 'Status pesanan diperbarui.');
}
}