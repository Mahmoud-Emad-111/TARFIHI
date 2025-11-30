<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanProperty extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function plan(){
        return $this->belongsTo(Plan::class,'plan_id');
    }

}
