<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();
        
        if ($search = $request->search) {
            $query->where(function($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('items', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhere('payment_method', 'like', "%{$search}%")
                  ->orWhere('total', 'like', "%{$search}%");
            });
        }
        
        $orders = $query->with('orderDetails.menu')->latest()->get();
        // Map fields for view
        $orders->map(function ($order) {
            $order->total_harga = $order->total;
            $order->metode_pembayaran = $order->payment_method;
            return $order;
        });

        return view('admin.order.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,cooking,ready,completed,dibatalkan'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function checkNewOrders(Request $request)
    {
        $lastId = $request->last_id;
        
        if (!$lastId) {
            $latest = Order::max('id');
            return response()->json(['new_order' => false, 'latest_id' => $latest ?: 0]);
        }

        $newOrderCount = Order::where('id', '>', $lastId)->count();
        $latestId = Order::max('id');
        
        return response()->json([
            'new_order' => $newOrderCount > 0,
            'latest_id' => $latestId ?: $lastId
        ]);
    }

    public function tracking(Request $request)
    {
        // For tracking, we mainly want to see orders that are not 'selesai' or 'dibatalkan'
        // Or we might want to see all orders today.
        $orders = Order::whereDate('created_at', today())
                       ->whereNotIn('status', ['selesai', 'dibatalkan'])
                       ->orderBy('created_at', 'asc')
                       ->get();
                       
        return view('admin.order.tracking', compact('orders'));
    }
}
