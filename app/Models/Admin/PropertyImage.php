<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyImage extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'property_id' => 'integer',
        'image'       => 'string',

    ];
}
