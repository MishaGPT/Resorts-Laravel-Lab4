<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['resort_id', 'user_name', 'comment', 'rating'];

    public function resort()
    {
        return $this->belongsTo(Resort::class);
    }

}
