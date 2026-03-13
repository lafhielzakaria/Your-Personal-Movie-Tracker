<?php

namespace App\Policies;

use App\Models\MovieList;
use App\Models\User;

class MovieListPolicy
{
    public function view(User $user, MovieList $movieList)
    {
        return $user->id === $movieList->user_id;
    }

    public function update(User $user, MovieList $movieList)
    {
        return $user->id === $movieList->user_id;
    }

    public function delete(User $user, MovieList $movieList)
    {
        return $user->id === $movieList->user_id;
    }
}
