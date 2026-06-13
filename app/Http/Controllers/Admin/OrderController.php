<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        if ($request->filled('status_order'))
            $query->where('status_order', $request->status_order);
        if ($request->filled('status_pembayaran'))
            $query->where('status_pembayaran', $request->status_pembayaran);
        if ($request->filled('tanggal'))
            $query->whereDate('created_at', $request->tanggal);
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function($x) use ($q) {
                $x->where('order_code','like',"%$q%")
                  ->orWhereHas('user', fn($u) => $u->where('name','like',"%$q%"));
            });
        }

        $orders = $query->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('user','details.menu');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status_order' => 'required|in:pending,diproses,dikirim,selesai,dibatalkan',
        ]);
        $order->update(['status_order' => $request->status_order]);
        return back()->with('success', 'Status pesanan diperbarui.');
    }
}