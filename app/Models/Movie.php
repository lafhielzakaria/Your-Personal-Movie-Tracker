<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = ['user_id', 'name', 'release_date'];

    protected $casts = [
        'release_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function movieLists()
    {
        return $this->belongsToMany(MovieList::class, 'list_movie');
    }
}
