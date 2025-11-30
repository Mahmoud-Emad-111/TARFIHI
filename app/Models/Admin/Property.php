<?php

namespace App\Models\Admin;

use App\Models\User;
use App\Models\User\Conversation;
use App\Constants\PaymentGatewayConst;
use App\Models\Frontend\PropertyReview;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Property extends Model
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

    protected $appends = [
        'editData',
    ];

    public function getEditDataAttribute() {
        $data = [
            'id'          => $this->id,
        ];

        return json_encode($data);
    }


    public function getStringStatusAttribute() {
        $status = $this->status;
        $data = [
            'class' => "",
            'value' => "",
        ];
        if($status == PaymentGatewayConst::STATUSSUCCESS) {
            $data = [
                'class'     => "badge badge--info",
                'value'     => __("Active"),
            ];
        }else if($status == PaymentGatewayConst::STATUSPENDING) {
            $data = [
                'class'     => "badge badge--warning",
                'value'     => __("Pending"),
            ];
        }else if($status == PaymentGatewayConst::EXPIRE) {
            $data = [
                'class'     => "badge badge--warning",
                'value'     => __("Expire"),
            ];
        }else if($status == PaymentGatewayConst::STATUSREJECTED) {
            $data = [
                'class'     => "badge badge--danger",
                'value'     => __("Rejected"),
            ];
        }

        return (object) $data;
    }


    public function scopeAuth($query) {
        $query->where("user_id",auth()->user()->id);
    }


    public function admin()
    {
        return $this->belongsTo(Admin::class,'admin_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function categoryData()
    {
        return $this->belongsTo(Category::class,'category');
    }
    public function subcategoryData()
    {
        return $this->belongsTo(SubCategory::class, 'subcategory', 'id');

    }

    public function propertyImage()
    {
        return $this->hasMany(PropertyImage::class,'property_id');
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function floorProperty()
    {
        return $this->hasMany(FloorPlan::class);
    }

    public function propertyReview()
    {
        return $this->hasMany(PropertyReview::class);
    }



}
