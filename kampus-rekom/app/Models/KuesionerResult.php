<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KuesionerResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mbti_type',
        'dimensi_ei',
        'dimensi_sn',
        'dimensi_tf',
        'dimensi_jp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}