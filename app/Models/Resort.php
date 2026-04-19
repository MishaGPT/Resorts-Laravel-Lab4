<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resort extends Model
{
    use HasFactory;

    protected $table = 'resorts';

    protected $fillable = ['name', 'price', 'image', 'description', 'long_description'];

    public function images()
    {
        return $this->hasMany(Image::class);
    }
}
