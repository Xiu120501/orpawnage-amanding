<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class MissingPetReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'pickup_date' => 'date:Y-m-d',
        'last_reposted_at' => 'date:Y-m-d',
        'last_seen_date' => 'date:Y-m-d',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($report) {
            if (empty($report->slug)) {
                $report->slug = Str::slug($report->pet_name . ' ' . $report->report_number);

                // Ensure slug is unique
                $originalSlug = $report->slug;
                $counter = 1;
                while (static::where('slug', $report->slug)->exists()) {
                    $report->slug = $originalSlug . '-' . $counter;
                    $counter++;
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
