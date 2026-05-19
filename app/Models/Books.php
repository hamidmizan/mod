<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Books extends Model
{
      use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'year',
        'category_id',
        'stock',
        ];

    public function categories()
    {
        return $this->belongsTo(Categories::class);
    }
     public function borrowings()
    {
        return $this->hasMany(Borrowings::class);
    }
}
