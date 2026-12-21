<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eligibility extends Model
{
    protected $table = 'eligibilities';
    protected $primaryKey = 'eligibilityId';

    protected $fillable = [
        'userId',
        'financialId',
        'criteriaId',
        'semester',
        'screeningResult',
        'screeningRemarks',
        'eligibilityStatus',
        'verifiedBy',
        'verificationDate',
        'justification',
        'notificationStatus',
        'notificationDate',
    ];

    protected function casts(): array
    {
        return [
            'verificationDate' => 'date',
            'notificationDate' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function financial()
    {
        return $this->belongsTo(Financial::class, 'financialId', 'financialId');
    }

    public function criteria()
    {
        return $this->belongsTo(SelectionCriteria::class, 'criteriaId', 'criteriaId');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verifiedBy', 'userId');
    }
}