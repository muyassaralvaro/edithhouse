<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    protected $table = 'table_pemasok';
    protected $primaryKey = 'id_pemasok';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_pemasok',
        'nama_pemasok',
        'hp_pemasok',
        'alamat'
    ];
}

