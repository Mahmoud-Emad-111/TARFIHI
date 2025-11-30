<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'name'        => 'string',
        'slug'        => 'string',
        'data'        => 'object',
        'category_id' => 'integer',
        'admin_id'    => 'integer',
        'status'      => 'integer'
    ];

    protected $appends = [
        'editData',
    ];

    public function getEditDataAttribute() {

        $data = [
            'id'          => $this->id,
            'name'        => $this->name,
            'data'        => $this->data,
            'category_id' => $this->category_id,
        ];

        return json_encode($data);
    }


    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function admin() {
        return $this->belongsTo(Admin::class);
    }

}
