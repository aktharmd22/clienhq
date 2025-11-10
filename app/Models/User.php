<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Role constants (for cleaner usage across controllers/views)
     */
    public const ROLE_SUPERADMIN = 'superadmin';
    public const ROLE_AGENCY_OWNER = 'agency_owner';
    public const ROLE_FREELANCER = 'freelancer';
    public const ROLE_TEAM_MEMBER = 'team_member';
    public const ROLE_CLIENT = 'client';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'role',
    ];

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
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Simple helpers for role-based checks
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isAgencyOwner(): bool
    {
        return $this->role === self::ROLE_AGENCY_OWNER;
    }

    public function isFreelancer(): bool
    {
        return $this->role === self::ROLE_FREELANCER;
    }

    public function isTeamMember(): bool
    {
        return $this->role === self::ROLE_TEAM_MEMBER;
    }

    public function isClient(): bool
    {
        return $this->role === self::ROLE_CLIENT;
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function clients()
    {
        return $this->hasMany(User::class, 'created_by')->where('role', self::ROLE_CLIENT);
    }

}
