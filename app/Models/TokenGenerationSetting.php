<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TokenGenerationSetting extends Model
{
    protected $primaryKey = 'settingId';

    protected $fillable = [
        'defaultTokenValue',
        'academicSession',
        'defaultExpiryDate',
    ];

    protected function casts(): array
    {
        return [
            'defaultTokenValue' => 'decimal:2',
            'defaultExpiryDate' => 'date',
        ];
    }
}
