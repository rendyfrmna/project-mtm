<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('user.cart')->with('error','Keranjang masih kosong.');
        $total      = collect($cart)->sum(fn($i) => $i['subtotal']);
        $ongkir     = 5000;
        $grandTotal = $total + $ongkir;
        $user       = auth()->user();
        return view('user.orders.checkout', compact('cart','total','ongkir','grandTotal','user'));
    }

    public function store(Request $request)
    {
        $request->validate(['alamat_pengiriman' => 'required|string|max:500']);
        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('user.cart')->with('error','Keranjang kosong.');

        $total      = collect($cart)->sum(fn($i) => $i['subtotal']);
        $ongkir     = 5000;
        $grandTotal = $total + $ongkir;

        DB::beginTransaction();
        try {
            $order = Order::create([
                'order_code'        => Order::generateOrderCode(),
                'user_id'           => auth()->id(),
                'total_harga'       => $total,
                'ongkir'            => $ongkir,
                'grand_total'       => $grandTotal,
                'status_order'      => 'pending',
                'status_pembayaran' => 'belum_bayar',
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'catatan'           => $request->catatan,
            ]);

            foreach ($cart as $item) {
                OrderDetail::create([
                    'order_id'     => $order->id,
                    'menu_id'      => $item['menu_id'],
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal'     => $item['subtotal'],
                ]);
            }

            DB::commit();
            session()->forget('cart');
            return redirect()->route('user.payment', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error','Gagal membuat pesanan: '.$e->getMessage());
        }
    }

    public function history()
    {
        $orders = Order::with('details.menu')
                       ->where('user_id', auth()->id())
                       ->latest()->paginate(10);
        return view('user.orders.history', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);
        $order->load('details.menu');
        return view('user.orders.show', compact('order'));
    }
}