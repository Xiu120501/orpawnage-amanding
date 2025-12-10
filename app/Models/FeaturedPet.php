<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeaturedPet extends Model
{
    protected $table = 'featured_pets';

    // The primary key is 'id' (auto-increment) - this is default, so you can omit it
    // protected $primaryKey = 'id'; 

    protected $fillable = ['pet_id', 'adoption_probability'];

    protected $casts = [
        'adoption_probability' => 'decimal:4',
    ];

    public function pet()
    {
        return $this->belongsTo(\App\Models\Pet::class, 'pet_id', 'id');
    }
}
