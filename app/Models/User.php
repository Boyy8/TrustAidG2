<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // 1. Custom Primary Key from SDD
    protected $primaryKey = 'userId';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'roleId',
        'userName',
        'userPassword',
        'userEmail',
        'userPhoneNumber',
        // Module 1: account activation
        'matricNo',
        'isActive',
        'activationToken',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'userPassword',
        'remember_token',
        'activationToken',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'userPassword' => 'hashed',
            'isActive'     => 'boolean',
        ];
    }

    /**
     * Tell Laravel Auth to use 'userPassword' instead of 'password'
     */
    public function getAuthPassword()
    {
        return $this->userPassword;
    }

    /**
     * Where each role lands after login (Module 4 home pages).
     */
    public function homeUrl(): string
{
    return match ($this->role->roleName ?? null) {
        'Student'      => route('student.redemption', $this->userId),
        'PETAKOM Mart' => route('petakom.redemption'),
        'TD HEPA'      => route('tdhepa.logs'),
        'Admin'        => route('admin.monitoring'),
        default        => route('login'),
    };
}

    // --- Eloquent Relationships from SDD ---

    public function role()
    {
        return $this->belongsTo(Role::class, 'roleId', 'roleId');
    }

    public function financial()
    {
        return $this->hasOne(Financial::class, 'userId', 'userId');
    }

    public function eligibilities()
    {
        return $this->hasMany(Eligibility::class, 'userId', 'userId');
    }

    public function tokens()
    {
        return $this->hasMany(Token::class, 'userId', 'userId');
    }

    public function transactionLogs()
    {
        return $this->hasMany(TransactionLog::class, 'userId', 'userId');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'userId', 'userId');
    }
}