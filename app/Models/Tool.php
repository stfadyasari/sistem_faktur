<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'condition',
        'fine'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
