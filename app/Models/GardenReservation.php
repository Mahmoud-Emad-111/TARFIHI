<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GardenReservation extends Model
{
    use HasFactory;

    protected $table = 'garden_reservations';
    protected $guarded = ['id'];

    protected $casts = [
        'user_id' => 'integer',
        'garden_id' => 'integer',
        'tickets_count' => 'integer',
        'adults' => 'integer',
        'children' => 'integer',
        'visit_date' => 'date',
        'visit_time' => 'string',
        'total_price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function garden()
    {
        return $this->belongsTo(Garden::class,'garden_id');
    }

    public function categories()
    {
        return $this->belongsToMany(\App\Models\Admin\Category::class, 'garden_reservation_category', 'reservation_id', 'category_id')
                    ->withPivot(['quantity','price'])
                    ->withTimestamps();
    }
}
