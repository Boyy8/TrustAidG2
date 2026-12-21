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
        // Module 2: student details & profile
        'fullName',
        'cgpa',
        'address',
        'bankName',
        'bankAccountNumber',
        'mustChangePassword',
        'profileCompletedAt',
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
        'bankAccountNumber',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'userPassword'       => 'hashed',
            'isActive'           => 'boolean',
            'cgpa'               => 'decimal:2',
            'bankAccountNumber'  => 'encrypted',
            'mustChangePassword' => 'boolean',
            'profileCompletedAt' => 'datetime',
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
    if (($this->role->roleName ?? null) === 'Student' && $this->mustChangePassword) {
        return route('module2.student.password');
    }

    return match ($this->role->roleName ?? null) {
        'Student'         => route('student.redemption', $this->userId),
        'PETAKOM Mart'    => route('petakom.redemption'),
        'TD HEPA'         => route('module2.criteria.index'),
        'Admin'           => route('module2.screening.index'),
        'PETAKOM Advisor' => route('module2.approved.index'),
        default           => route('login'),
    };
}

    public function maskedBankAccountNumber(): ?string
    {
        $account = $this->bankAccountNumber;
        if ($account === null || $account === '') {
            return null;
        }

        $len = strlen($account);
        if ($len <= 4) {
            return str_repeat('*', $len);
        }

        return str_repeat('*', $len - 4) . substr($account, -4);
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