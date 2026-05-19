<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Borrowings extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'return_date',
        'status',
        ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
     public function books()
    {
        return $this->belongsTo(Books::class);
    }
}
