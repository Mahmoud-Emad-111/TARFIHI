<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Admin\SubCategory;

class Category extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'name'      => 'string',
        'slug'      => 'string',
        'data'       => 'object',
        'title_ar'   => 'string',
        'title_en'   => 'string',
        'image'      => 'string',
        'admin_id'   => 'integer',
        'status'    => 'integer',
        'price'     => 'decimal:2',

    ];

    protected $appends = [
        'editData',
        'api_data',
    ];

    public function getEditDataAttribute() {

        $data = [
            'id'        => $this->id,
            'title_ar'  => $this->title_ar ?? ($this->data?->language?->ar->name ?? $this->name ?? ''),
            'title_en'  => $this->title_en ?? ($this->data?->language?->en->name ?? $this->name ?? ''),
            'image'     => $this->image ?? '',
            'status'    => $this->status ?? 0,
            'price'     => $this->price ?? 0,
            'data'      => $this->data,
        ];

        return json_encode($data);
    }


    public function getApiDataAttribute() {
        return [
            'id' => $this->id,
            'title_ar' => $this->title_ar ?? ($this->data?->language?->ar->name ?? $this->name ?? ''),
            'title_en' => $this->title_en ?? ($this->data?->language?->en->name ?? $this->name ?? ''),
            'image'    => $this->image ?? '',
            'status'   => $this->status ?? 0,
            'price'    => $this->price ?? 0,
        ];
    }


    public function admin() {
        return $this->belongsTo(Admin::class);
    }


    public function subcategories() {
        return $this->hasMany(SubCategory::class);
    }

    public function gardens()
    {
        return $this->belongsToMany(\App\Models\Garden::class, 'category_garden', 'category_id', 'garden_id');
    }



}
