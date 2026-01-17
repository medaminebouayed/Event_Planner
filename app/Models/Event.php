<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'mab_events';
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'place',
        'price',
        'category_id',
        'capacity',
        'image',
        'created_by',
        'is_free',
        'status',
    ];
    protected $casts = [
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
    ];
    
    public function categorie()
    {
        return $this->belongsTo(Categorie::class,'category_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }
    public function registrations()
    {
        return $this->hasMany(Registration::class,'event_id');
    }
    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'registrations')
                    ->withTimestamps();
    }

}
