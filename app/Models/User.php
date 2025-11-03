<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    // ];

    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'banned_at' => 'datetime',
            'temporarily_banned_at' => 'datetime',
            'temporary_ban_expires_at' => 'datetime',
        ];
    }

    /**
     * Override delete to archive username before soft deleting.
     * This prevents username reuse while allowing email reuse.
     */
    public function delete()
    {
        // Archive the username by appending timestamp
        // This makes it impossible to reuse the username
        $this->username = $this->username . '_deleted_' . time();
        $this->save();

        return parent::delete();
    }

    public function adoptionApplications()
    {
        return $this->hasMany(AdoptionApplication::class);
    }

    public function surrenderApplications()
    {
        return $this->hasMany(SurrenderApplication::class);
    }

    public function animalAbuseReports()
    {
        return $this->hasMany(AnimalAbuseReport::class);
    }

    public function missingPetReports()
    {
        return $this->hasMany(MissingPetReport::class);
    }

    public function bugReports()
    {
        return $this->hasMany(BugReport::class);
    }
}
