<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    use HasFactory;
    protected $table = 'otps';

    protected $fillable = [
        'mobile_number',
        'code',
        'expires_at',
    ];

    /**
     * التحقق مما إذا كان الكود قد انتهت صلاحيته
     */
    public function isExpired()
    {
        return $this->expires_at->isPast();
    }
}