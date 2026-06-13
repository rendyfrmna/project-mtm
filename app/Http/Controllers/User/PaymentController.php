<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);

        if ($order->status_pembayaran === 'lunas') {
            return redirect()->route('user.orders.show', $order->id)
                             ->with('success', 'Pesanan sudah dibayar.');
        }

        $order->load('details.menu', 'user');

        if (!$order->snap_token) {
            try {
                $params = [
                    'transaction_details' => [
                        'order_id'     => $order->order_code,
                        'gross_amount' => (int) $order->grand_total,
                    ],
                    'customer_details' => [
                        'first_name' => $order->user->name,
                        'email'      => $order->user->email,
                        'phone'      => $order->user->phone ?? '',
                    ],
                    'item_details' => $this->buildItems($order),
                    'callbacks'    => [
                        'finish' => route('user.payment.finish', $order->id),
                    ],
                ];
                $order->update(['snap_token' => Snap::getSnapToken($params)]);
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal ke payment gateway: ' . $e->getMessage());
            }
        }

        return view('user.payment.show', compact('order'));
    }

    /**
     * Dipanggil setelah user selesai di popup Midtrans.
     * Langsung cek status ke Midtrans API (tidak nunggu webhook).
     */
    public function finish(Request $request, Order $order)
    {
        // Jangan update kalau sudah lunas
        if ($order->status_pembayaran !== 'lunas') {
            try {
                // Tanya langsung ke Midtrans: status transaksi ini apa?
                $status = Transaction::status($order->order_code);

                $statusPembayaran = match(true) {
                    in_array($status->transaction_status, ['capture', 'settlement']) => 'lunas',
                    in_array($status->transaction_status, ['cancel', 'deny', 'expire']) => 'gagal',
                    default => 'pending',
                };

                $order->update([
                    'status_pembayaran' => $statusPembayaran,
                    'payment_type'      => $status->payment_type ?? null,
                    'transaction_id'    => $status->transaction_id ?? null,
                    // Kalau lunas → otomatis ubah status order ke diproses
                    'status_order'      => ($statusPembayaran === 'lunas') ? 'diproses' : $order->status_order,
                ]);

            } catch (\Exception $e) {
                // Kalau gagal cek ke Midtrans, tetap redirect tapi tidak update
            }
        }

        $order->refresh();

        if ($order->status_pembayaran === 'lunas') {
            return redirect()->route('user.orders.show', $order->id)
                             ->with('success', '✅ Pembayaran berhasil! Pesanan kamu sedang diproses.');
        }

        if ($order->status_pembayaran === 'pending') {
            return redirect()->route('user.orders.show', $order->id)
                             ->with('success', '⏳ Pembayaran sedang diproses. Kami akan update statusnya segera.');
        }

        return redirect()->route('user.orders.show', $order->id)
                         ->with('error', 'Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
    }

    /**
     * Webhook dari Midtrans (opsional, sebagai backup).
     */
    public function callback(Request $request)
    {
        try {
            $notif = new Notification();
            $order = Order::where('order_code', $notif->order_id)->first();
            if (!$order) return response()->json(['message' => 'Not found'], 404);

            $status = match(true) {
                $notif->transaction_status === 'capture' && $notif->fraud_status === 'accept' => 'lunas',
                $notif->transaction_status === 'settlement' => 'lunas',
                in_array($notif->transaction_status, ['cancel', 'deny', 'expire']) => 'gagal',
                default => 'pending',
            };

            $order->update([
                'status_pembayaran' => $status,
                'payment_type'      => $notif->payment_type,
                'transaction_id'    => $notif->transaction_id,
                'status_order'      => ($status === 'lunas') ? 'diproses' : $order->status_order,
            ]);

            return response()->json(['message' => 'OK']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    private function buildItems(Order $order): array
    {
        $items = [];
        foreach ($order->details as $d) {
            $items[] = [
                'id'       => 'MENU-' . $d->menu_id,
                'price'    => (int) $d->harga_satuan,
                'quantity' => $d->jumlah,
                'name'     => substr($d->menu->nama_menu, 0, 50),
            ];
        }
        if ($order->ongkir > 0) {
            $items[] = ['id' => 'ONGKIR', 'price' => (int) $order->ongkir, 'quantity' => 1, 'name' => 'Ongkos Kirim'];
        }
        return $items;
    }
}