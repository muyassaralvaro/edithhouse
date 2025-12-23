<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBahanBaku extends Model
{
    protected $table = 'detail_bahan_baku';
    protected $primaryKey = null;
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_item',
        'id_bahan_baku',
        'jumlah_satuan',
        'satuan'
    ];

    // Override save to handle composite key
    public function save(array $options = [])
    {
        if ($this->exists) {
            $query = static::where('id_item', $this->id_item)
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
        return static::where('id_item', $this->id_item)
            ->where('id_bahan_baku', $this->id_bahan_baku)
            ->delete();
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'id_item');
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan_baku');
    }
}

