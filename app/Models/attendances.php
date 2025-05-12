<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class attendances extends Model
{
    //
    protected $guarded = [];
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function lecture() {
        return $this->belongsTo(lectures::class);
    }
    public function course()
{
    return $this->belongsTo(courses::class);
}

}
