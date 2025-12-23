<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'table_bahan_baku';
    protected $primaryKey = 'id_bahan_baku';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_bahan_baku',
        'nama_bahan',
        'stok',
        'safety_stock'
    ];

    public function detailPasok()
    {
        return $this->hasMany(DetailPasok::class, 'id_bahan_baku');
    }

    public function detailBahanBaku()
    {
        return $this->hasMany(DetailBahanBaku::class, 'id_bahan_baku');
    }
}

