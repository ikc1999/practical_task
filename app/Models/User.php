<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents an Authenticatable User in the CRM system.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get contacts where this user is assigned as sales manager.
     *
     * @return HasMany
     */
    public function managedContacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'sales_manager_id');
    }

    /**
     * Get contacts where this user is assigned as lead generator.
     *
     * @return HasMany
     */
    public function generatedLeads(): HasMany
    {
        return $this->hasMany(Contact::class, 'lead_generator_id');
    }

    /**
     * Get tasks assigned to this user.
     *
     * @return HasMany
     */
    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /**
     * Get AI queries executed by this user.
     *
     * @return HasMany
     */
    public function aiQueries(): HasMany
    {
        return $this->hasMany(AiQuery::class);
    }
}
