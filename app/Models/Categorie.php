<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{

    protected $table = 'mab_categories';
    protected $fillable = [
        'name',
 
    ];
     public function events()
    {
        return $this->hasMany(Event::class, 'category_id');
    }
}
