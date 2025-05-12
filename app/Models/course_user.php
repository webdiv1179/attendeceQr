<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class course_user extends Model
{
    //
    protected $guarded = [];
    protected $table = 'course_user';
    protected $fillable = ['course_id', 'user_id'];

    public function course() {
        return $this->belongsTo(courses::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
