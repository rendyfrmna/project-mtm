<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code','user_id','total_harga','ongkir','grand_total',
        'status_order','status_pembayaran','snap_token','payment_type',
        'transaction_id','catatan','alamat_pengiriman',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'ongkir'      => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function user()    { return $this->belongsTo(User::class); }
    public function details() { return $this->hasMany(OrderDetail::class); }

    public static function generateOrderCode(): string
    {
        $date  = now()->format('Ymd');
        $count = static::whereDate('created_at', today())->count() + 1;
        return 'ORD-'.$date.'-'.str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusOrderBadgeAttribute(): string
    {
        return match($this->status_order) {
            'pending'    => 'badge-warning',
            'diproses'   => 'badge-info',
            'dikirim'    => 'badge-primary',
            'selesai'    => 'badge-success',
            'dibatalkan' => 'badge-danger',
            default      => 'badge-secondary',
        };
    }

    public function getStatusPembayaranBadgeAttribute(): string
    {
        return match($this->status_pembayaran) {
            'belum_bayar' => 'badge-secondary',
            'pending'     => 'badge-warning',
            'lunas'       => 'badge-success',
            'gagal'       => 'badge-danger',
            default       => 'badge-secondary',
        };
    }

    public function getStatusOrderLabelAttribute(): string
    {
        return match($this->status_order) {
            'pending'    => 'Menunggu',
            'diproses'   => 'Diproses',
            'dikirim'    => 'Dikirim',
            'selesai'    => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default      => ucfirst($this->status_order),
        };
    }
}