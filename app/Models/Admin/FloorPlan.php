<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FloorPlan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'property_id' => 'integer',
        'user_id'     => 'integer',
        'admin_id'    => 'integer',
        'title'       => 'string',
        'data'        => 'object',
        'image'       => 'string',
        'bedrooms'    => 'integer',
        'bathrooms'   => 'integer',
        'sqft'        => 'string',
    ];

    protected $appends = [
        'editData',
    ];

    public function getEditDataAttribute() {

        $data = [
            'id'           => $this->id,
            'property_id' => $this->property_id,
            'title'        => $this->title,
            'data'         => $this->data,
            'image'        => $this->image,
            'bedrooms'     => $this->bedrooms,
            'bathrooms'    => $this->bathrooms,
            'sqft'         => $this->sqft,

        ];

        return json_encode($data);
    }


    public function propertyData()
    {
        return $this->belongsTo(Property::class,'property_id','id');
    }


}
