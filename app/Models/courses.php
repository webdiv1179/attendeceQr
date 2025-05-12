<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class courses extends Model
{
    //
    protected $guarded = [];
    public function teacher() {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function lectures() {
        return $this->hasMany(lectures::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'course_user');
    }
    public function students() {
        return $this->belongsToMany(User::class);
    }
}
