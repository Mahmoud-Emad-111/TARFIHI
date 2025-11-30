<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyDraft extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'admin_id'               => 'integer',
        'user_id'                => 'integer',
        'data'                   => 'object',
        'title'                  => 'string',
        'slug'                   => 'string',
        'description'            => 'string',
        'type'                   => 'string',
        'plan_id'                => 'integer',
        'category'               => 'integer',
        'subcategory'            => 'integer',
        'price'                  => 'decimal:8',
        'offer_price'            => 'decimal:8',
        'per_sqft_price'         => 'decimal:8',
        'qty'                    => 'integer',
        'area'                   => 'string',
        'rooms'                  => 'integer',
        'address'                => 'string',
        'country'                => 'string',
        'city'                   => 'string',
        'year_build'             => 'string',
        'amenities'              => 'object',
        'sqft'                   => 'string',
        'bathrooms_sqft'         => 'string',
        'heating'                => 'string',
        'property_id'            => 'string',
        'area_size'              => 'string',
        'size_prefix'            => 'string',
        'land_area'              => 'string',
        'land_area_side_postfix' => 'string',
        'bedrooms'               => 'string',
        'bathrooms'              => 'string',
        'garages'                => 'string',
        'garage_size'            => 'string',
        'map'                    => 'string',
        'details'                => 'object',
        'featured'               => 'string',
        'property_attachment'    => 'string',
        'view'                   => 'integer',
        'reject_reason'          => 'string',
        'visual_tour'            => 'string',
        'book_appointment'       => 'string',
        'status'                 => 'integer',
        'admin_permission'       => 'boolean',
        'user_permission'        => 'boolean',

    ];



    

}
