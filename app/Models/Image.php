<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = ['resort_id', 'description', 'image'];

    // Зворотний зв'язок: зображення належить курорту [cite: 245-247]
    public function resort()
    {
        return $this->belongsTo(Resort::class);
    }
}