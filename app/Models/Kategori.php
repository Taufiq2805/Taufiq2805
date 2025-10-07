<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;
    protected $fillable = ['nama_kategori'];
    public $timestamps = true;

     // relasi ke tabel telepon
     public function produck ()
     {
         return $this->hasMany(Produck::class);
     }
}
