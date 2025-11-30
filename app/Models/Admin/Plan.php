<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'type'              => 'object',
        'tag'               => 'integer',
        'price'             => 'decimal:8',
        'expiration_date'   => 'string',
        'expiration_day'    => 'string',
        'property_listing'  => 'integer',
        'listings'          => 'integer',
        'featured_property' => 'integer',
    ];

    protected $appends = [
        'editData',
    ];

    public function getEditDataAttribute() {

        $data = [
            'id'                => $this->id,
            'type'              => $this->type,
            'tag'               => $this->tag,
            'price'             => $this->price,
            'expiration_date'   => $this->expiration_date,
            'expiration_day'    => $this->expiration_day,
            'property_listing'  => $this->property_listing,
            'listings'          => $this->listings,
            'featured_property' => $this->featured_property,
            'status' => $this->status,
        ];

        return json_encode($data);
    }


}
