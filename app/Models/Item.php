<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'table_item';
    protected $primaryKey = 'id_item';
    public $timestamps = false;

    protected $fillable = [
        'nama_item',
        'harga',
        'diskon',
        'stok'
    ];

    public function detailBahanBaku()
    {
        return $this->hasMany(DetailBahanBaku::class, 'id_item');
    }

    public function detailInvoice()
    {
        return $this->hasMany(DetailInvoice::class, 'id_item');
    }
}

