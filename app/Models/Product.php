<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['nama_produk', 'foto', 'merk', 'harga', 'stok', 'tanggal_produksi'];
    public $timestamps = true;

    public function deleteImage()
    {
        if ($this->foto && file_exists(public_path('storage/product' . $this->foto))) {
            return unlink(public_path('storage/product' . $this->foto));
        }
    }
}
