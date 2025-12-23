<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailInvoice extends Model
{
    protected $table = 'detail_invoice';
    protected $primaryKey = null;
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_invoice',
        'id_item',
        'qty',
        'harga_satuan',
        'subtotal'
    ];

    // Override save to handle composite key
    public function save(array $options = [])
    {
        if ($this->exists) {
            $query = static::where('id_invoice', $this->id_invoice)
                ->where('id_item', $this->id_item);
            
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
        return static::where('id_invoice', $this->id_invoice)
            ->where('id_item', $this->id_item)
            ->delete();
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'id_invoice');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'id_item');
    }
}

