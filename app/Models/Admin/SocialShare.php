<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialShare extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'name' => 'string',
        'slug' => 'string',
        'status' => 'boolean',
    ];

     protected $appends = [
        'editData',
    ];

    public function getEditDataAttribute() {

        $data = [
            'id'   => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
        ];

        return json_encode($data);
    }



}
