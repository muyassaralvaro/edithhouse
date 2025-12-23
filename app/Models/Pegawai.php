<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'table_pegawai';
    protected $primaryKey = 'id_pegawai';
    public $incrementing = false; // Set to false if id_pegawai is not auto-incrementing
    public $timestamps = false;

    protected $fillable = [
        'id_pegawai',
        'nama_pegawai',
        'username',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
    ];
}

