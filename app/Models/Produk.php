<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    public $timestamps = true;
    protected $table = "produk";
    protected $guarded = ['id'];
    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'detail',
        'harga',
        'berat',
        'stok',
        'foto',
        'status',
        'user_id', // tambahkan ini jika belum ada
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gambar()
    {
        return $this->hasMany(FotoProduk::class);
    }

}