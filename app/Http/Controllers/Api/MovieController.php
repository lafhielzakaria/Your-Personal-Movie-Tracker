<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MovieController extends Controller
{
    use AuthorizesRequests;
   public function index (Request $request){
    $movies = $request->user()->movies()->with('movieLists')->get();
    return response()->json($movies);
   }
   public function store (Request $request){
    $request->validate([
        'name' => 'required|max:27',
        'release_date' => 'required|date',
    ]);
    $request->user()->movies()->create($request->all());
    return response()->json([
     "message" => "Movie created with success",
    ]);
   }
}
