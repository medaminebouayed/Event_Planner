<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $table = 'mab_registrations';
    protected $fillable = [
        'user_id',
        'event_id',
        'created_at'
    ];
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function event()
    {
        return $this->belongsTo(Event::class,'event_id');
    }
}
