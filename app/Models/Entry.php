<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    protected $fillable =[
        'category_id', 'title', 'slug', 'subtitle', 'aliases',
        'status_badge', 'summary', 'body_markdown', 'metadata',
        'thumbnail_path', 'is_featured', 'published_at', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'aliases' => 'array',
        'metadata' => 'array',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function outgoingRelations()
    {
        return $this->hasMany(EntryRelation::class, 'source_entry_id')->with('target');
    }

    public function incomingRelations()
    {
        return $this->hasMany(EntryRelation::class, 'target_entry_id')->with('source');
    }

    public function timelines()
    {
        return $this->hasMany(Timeline::class, 'related_entry_id');
    }
}
