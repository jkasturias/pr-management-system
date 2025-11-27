<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property string $name
 * @property string $username
 * @property string $password
 * @property string $role
 * @property string|null $branch
 * @property string|null $department
 */

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'branch',
        'department',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relationship: A user has many related section entries (via section_user table)
     */
public function sectionUsers()
{
    return $this->hasMany(SectionUser::class);
}

// Access sections as an array of strings
public function getSectionsAttribute()
{
    return $this->sectionUsers->pluck('section')->toArray();
}


    /**
     * Check if user has access to a specific section
     */
    public function hasSection($section)
    {
        return in_array($section, $this->sections);
    }
}
