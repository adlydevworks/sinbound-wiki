<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timeline extends Model
{
    protected $fillable = [
        'title', 'slug', 'era', 'year_label', 'sort_order',
        'summary', 'description', 'related_entry_id',
    ];

    public function relatedEntry()
    {
        return $this->belongsTo(Entry::class, 'related_entry_id');
    }
}
