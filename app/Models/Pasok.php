<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasok extends Model
{
    protected $table = 'table_pasok';
    protected $primaryKey = 'id_pasok';
    public $timestamps = false;

    protected $fillable = [
        'id_pemasok',
        'tanggal_pasok',
        'id_pegawai',
        'total_harga',
        'nomor_nota_pembelian'
    ];

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'id_pemasok');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function detailPasok()
    {
        return $this->hasMany(DetailPasok::class, 'id_pasok');
    }
}

