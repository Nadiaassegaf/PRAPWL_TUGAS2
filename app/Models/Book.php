<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'year',
        'publisher',
        'city',
        'cover',
        'category_id',
        'bookshelf_id'
    ];

    // relasi ke category
    public function category()
    {
        return $this->belongsTo(category::class);
    }

    // relasi ke bookshelf
    public function bookshelf()
    {
        return $this->belongsTo(bookshelf::class);
    }

    // relasi ke loan detail
    public function loanDetails()
    {
        return $this->hasMany(loanDetail::class);
    }
}