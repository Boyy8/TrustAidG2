<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Token extends Model
{
    protected $primaryKey = 'tokenId';

    protected $fillable = [
        'userId',
        'approvalStatus',
        'verifiedBy',
        'verificationDate',
        'notificationStatus',
        'notificationDate',
        'academicSession',
        'tokenValue',
        'tokenBalance',
        'tokenStatus',
        'allocatedItem',
        'creationDate',
        'expiryDate',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verifiedBy', 'userId');
    }

    public function transactionLogs()
    {
        return $this->hasMany(TransactionLog::class, 'tokenId', 'tokenId');
    }
}