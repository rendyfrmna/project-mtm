<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_menu'      => Menu::count(),
            'total_pesanan'   => Order::count(),
            'total_user'      => User::where('role','user')->count(),
            'pendapatan_hari' => Order::whereDate('created_at', today())
                                      ->where('status_pembayaran','lunas')
                                      ->sum('grand_total'),
            'pesanan_pending' => Order::where('status_order','pending')->count(),
            'pesanan_proses'  => Order::where('status_order','diproses')->count(),
        ];

        $pesananTerbaru = Order::with('user')->latest()->take(10)->get();

        $grafikData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $grafikData[] = [
                'tanggal'    => $date->format('d M'),
                'pendapatan' => Order::whereDate('created_at', $date)
                                     ->where('status_pembayaran','lunas')
                                     ->sum('grand_total'),
            ];
        }

        return view('admin.dashboard', compact('stats','pesananTerbaru','grafikData'));
    }
}