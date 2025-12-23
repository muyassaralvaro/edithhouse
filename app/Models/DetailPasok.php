<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPasok extends Model
{
    protected $table = 'detail_pasok';
    protected $primaryKey = null;
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pasok',
        'id_bahan_baku',
        'qty',
        'harga_satuan',
        'subtotal'
    ];

    // Override save to handle composite key
    public function save(array $options = [])
    {
        if ($this->exists) {
            // Update using composite key
            $query = static::where('id_pasok', $this->id_pasok)
                ->where('id_bahan_baku', $this->id_bahan_baku);
            
            $dirty = $this->getDirty();
            if (count($dirty) > 0) {
                $query->update($dirty);
            }
            
            $this->syncOriginal();
            return true;
        }
        
        return parent::save($options);
    }

    // Override delete to handle composite key  
    public function delete()
    {
        return static::where('id_pasok', $this->id_pasok)
            ->where('id_bahan_baku', $this->id_bahan_baku)
            ->delete();
    }

    public function pasok()
    {
        return $this->belongsTo(Pasok::class, 'id_pasok');
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan_baku');
    }
}

