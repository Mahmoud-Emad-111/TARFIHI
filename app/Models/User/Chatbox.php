<?php

namespace App\Models\User;

use App\Models\Admin\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chatbox extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function conversation() {
        return $this->hasMany(Conversation::class,"chatbox_id");
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function property() {
        return $this->belongsTo(Property::class,'property_id');
    }

    public function creator(){
        return $this->belongsTo(User::class,'creator_id');
    }

}
