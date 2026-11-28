<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerVerification extends Model
{
    protected $fillable = [
        'user_id',
        'verified_by',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
