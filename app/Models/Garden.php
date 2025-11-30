<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Garden extends Model
{
    use HasFactory;

    protected $table = 'gardens';
    protected $guarded = ['id'];

    protected $casts = [
        'city_id' => 'integer',
        'area_id' => 'integer',
        'owner_id' => 'integer',
        'park_area' => 'decimal:2',
        'foundation_date' => 'date',
        'order' => 'integer',
        'active' => 'integer',
        'views' => 'integer',
        'country' => 'string',
        'state' => 'string',
        'special' => 'integer',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'ticket_price' => 'decimal:2',
    ];

    public function propertyImage()
    {
        return $this->hasMany(\App\Models\Admin\PropertyImage::class, 'property_id');
    }

    public function gardenImages()
    {
        return $this->hasMany(\App\Models\Admin\GardenImage::class, 'garden_id');
    }

    public function gardenMessages()
    {
        return $this->hasMany(\App\Models\GardenMessage::class, 'garden_id');
    }

    public function favourites()
    {
        return $this->hasMany(\App\Models\GardenFavourite::class, 'garden_id');
    }

    public function categories()
    {
        return $this->belongsToMany(\App\Models\Admin\Category::class, 'category_garden', 'garden_id', 'category_id');
    }

    public function admin()
    {
        return $this->belongsTo(\App\Models\Admin\Admin::class,'created_by');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function getStringStatusAttribute()
    {
        $status = $this->active;
        $data = ['class' => '', 'value' => ''];
        if ($status == 1) $data = ['class' => 'badge badge--info', 'value' => __('Active')];
        else $data = ['class' => 'badge badge--warning', 'value' => __('Inactive')];
        return (object) $data;
    }

    public function getAmenitiesAttribute()
    {
        if ($this->facilities) {
            $decoded = json_decode($this->facilities, true);
            return is_array($decoded) ? $decoded : [];
        }
        return [];
    }

    public function getDataAttribute()
    {
        $lang = [];
        $lang['en'] = (object)[
            'title' => $this->title_en ?? null,
            'address' => $this->address_en ?? null,
            'description' => $this->description_en ?? null,
        ];
        $lang['ar'] = (object)[
            'title' => $this->title_ar ?? null,
            'address' => $this->address_ar ?? null,
            'description' => $this->description_ar ?? null,
        ];
        return (object)['language' => (object) $lang];
    }

    public function getEditDataAttribute()
    {
        return json_encode(['id' => $this->id]);
    }

}
