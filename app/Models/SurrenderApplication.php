<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SurrenderApplication extends Model
{
    // protected $casts = [
    //     'pickup_date' => 'date:Y-m-d', // Ensures it's treated as a Carbon instance
    //     'surrender_date' => 'date:Y-m-d',
    //     'birthdate' => 'date:Y-m-d',
    // ];

    use SoftDeletes;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
