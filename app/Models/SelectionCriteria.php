<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelectionCriteria extends Model
{
    protected $table = 'selection_criteria';
    protected $primaryKey = 'criteriaId';

    protected $fillable = [
        'semester',
        'maxFamilyIncome',
        'minCgpa',
        'zakatRule',
        'scholarshipRule',
        'ptptnRule',
        'createdBy',
        'isActive',
    ];

    protected function casts(): array
    {
        return [
            'maxFamilyIncome' => 'decimal:2',
            'minCgpa' => 'decimal:2',
            'isActive' => 'boolean',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'createdBy', 'userId');
    }

    public function eligibilities()
    {
        return $this->hasMany(Eligibility::class, 'criteriaId', 'criteriaId');
    }
}
