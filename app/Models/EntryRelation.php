<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntryRelation extends Model
{
    protected $fillable = ['source_entry_id', 'target_entry_id', 'relation_type', 'notes'];

    public function source()
    {
        return $this->belongsTo(Entry::class, 'source_entry_id');
    }

    public function target()
    {
        return $this->belongsTo(Entry::class, 'target_entry_id');
    }
}
