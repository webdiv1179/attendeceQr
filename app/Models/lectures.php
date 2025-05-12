<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class lectures extends Model
{
    //
    protected $guarded = [];
    public function course() {
        return $this->belongsTo(courses::class);
    }

    public function attendances() {
        return $this->hasMany(attendances::class);
    }
}
