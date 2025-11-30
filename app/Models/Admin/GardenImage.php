<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GardenImage extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'garden_id' => 'integer',
        'image'     => 'string',
    ];
}
