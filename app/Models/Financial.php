<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Financial extends Model
{
    protected $table = 'financials';
    protected $primaryKey = 'financialId';

    protected $fillable = [
        'userId',
        'familyIncome',
        'financialAid',
        'zakatStatus',
        'scholarshipStatus',
        'ptptnStatus',
    ];

    protected function casts(): array
    {
        return [
            'familyIncome'      => 'decimal:2',
            'zakatStatus'       => 'boolean',
            'scholarshipStatus' => 'boolean',
            'ptptnStatus'       => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function eligibilities()
    {
        return $this->hasMany(Eligibility::class, 'financialId', 'financialId');
    }
}