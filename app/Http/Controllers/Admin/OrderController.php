<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
  public function index()
  {
    $orders = Order::withCount('items')->latest()->get();

    return view('admin.order.index', compact('orders'));
  }

  public function show($id)
  {
    $order = Order::with('items')->findOrFail($id);

    return view('admin.order.show', compact('order'));
  }

  public function update(Request $request, $id)
  {
    $order = Order::findOrFail($id);

    $data = $request->validate([
      'status' => 'required|in:pending,processing,completed,cancelled',
    ]);

    $order->update($data);

    return redirect()->route('admin.order.show', $order->id)->with('success', 'Status pesanan berhasil diperbarui.');
  }
}
