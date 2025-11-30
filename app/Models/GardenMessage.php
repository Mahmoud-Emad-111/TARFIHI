<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GardenMessage extends Model
{
    use HasFactory;

    protected $table = 'garden_messages';
    protected $guarded = ['id'];

    protected $casts = [
        'visible' => 'integer',
        'seen' => 'integer',
    ];

    public function garden()
    {
        return $this->belongsTo(Garden::class, 'garden_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
