<?php

namespace App\Models\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PropertyReport extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'property_id' => 'integer',
        'user_id'       => 'integer',
        'report_message' => 'string',

    ];

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getEditDataAttribute() {
        $data = [
            'id'             => $this->id,
            'report_message' => $this->report_message,
        ];

        return json_encode($data);
    }

}
