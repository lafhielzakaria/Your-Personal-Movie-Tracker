<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MovieList;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MovieListController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request)
    {
        $lists = $request->user()->movieLists()->with('movies')->get();
        return response()->json($lists);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $list = $request->user()->movieLists()->create($request->all());

        return response()->json($list, 201);
    }

    public function show(Request $request, MovieList $list)
    {
        $this->authorize('view', $list);
        
        return response()->json($list->load('movies'));
    }

    public function update(Request $request, MovieList $list)
    {
        $this->authorize('update', $list);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $list->update($request->all());

        return response()->json($list);
    }

    public function destroy(Request $request, MovieList $list)
    {
        $this->authorize('delete', $list);

        $list->delete();

        return response()->json(['message' => 'List deleted successfully']);
    }

    public function addMovies(Request $request, MovieList $list)
    {
        $this->authorize('update', $list);

        $request->validate([
            'movie_ids' => 'required|array',
            'movie_ids.*' => 'exists:movies,id',
        ]);

        $list->movies()->syncWithoutDetaching($request->movie_ids);

        return response()->json($list->load('movies'));
    }
}
