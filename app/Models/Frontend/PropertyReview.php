<?php

namespace App\Models\Frontend;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PropertyReview extends Model
{
    use HasFactory;

    protected $guarded = ["id"];

    protected $casts = [
        'user_id'     => 'integer',
        'property_id' => 'integer',
        'review '     => 'string',
        'rating'      => 'integer',
        'date'        => 'string',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
