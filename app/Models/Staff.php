<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'status',
        'roles'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
