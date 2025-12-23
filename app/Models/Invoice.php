<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'table_invoice';
    protected $primaryKey = 'id_invoice';
    public $timestamps = false;

    protected $fillable = [
        'tanggal_invoice',
        'id_pelanggan',
        'total',
        'diskon_total',
        'terbilang',
        'id_pegawai'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function detailInvoice()
    {
        return $this->hasMany(DetailInvoice::class, 'id_invoice');
    }
}

