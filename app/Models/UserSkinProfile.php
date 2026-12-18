<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSkinProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'skin_type',
        'skin_concerns',
        'answers_data',
    ];

    protected $casts = [
        'skin_concerns' => 'array',
        'answers_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
