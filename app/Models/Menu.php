<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = ['nama_menu','deskripsi','harga','gambar','kategori','is_available'];

    protected $casts = [
        'harga'        => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function getHargaFormatAttribute(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(storage_path('app/public/'.$this->gambar))) {
            return asset('storage/'.$this->gambar);
        }
        $map = [
            'makanan' => 'https://placehold.co/400x300/c0392b/white?text='.urlencode($this->nama_menu),
            'minuman' => 'https://placehold.co/400x300/2980b9/white?text='.urlencode($this->nama_menu),
            'snack'   => 'https://placehold.co/400x300/27ae60/white?text='.urlencode($this->nama_menu),
        ];
        return $map[$this->kategori] ?? 'https://placehold.co/400x300/888/white?text=Menu';
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeByKategori($query, $k)
    {
        return $query->where('kategori', $k);
    }
}