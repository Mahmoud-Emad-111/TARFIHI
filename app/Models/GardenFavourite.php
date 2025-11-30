<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GardenFavourite extends Model
{
    use HasFactory;

    protected $table = 'garden_favourites';
    protected $guarded = ['id'];

    protected $casts = [
        'user_id' => 'integer',
        'garden_id' => 'integer',
        'status' => 'integer',
    ];
}
