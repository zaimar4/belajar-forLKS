<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieRequest;
use App\Http\Resources\MovieResource;
use App\Http\Services\MovieService;
use App\Models\Movie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function __construct(
        protected MovieService $movie_service
    )
    {}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = min($request->integer('per_page', 10), 100);
        $filters = $request->only(['search']);

        $movies = $this->movie_service->getAllMovie($perPage, $filters);

        return MovieResource::collection($movies)->additional([
            'message' => 'Successfully get all movies',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MovieRequest $request): JsonResponse
    {
        $movie = $this->movie_service->createMovie($request->validated());

        return response()->json([
            'message' => 'Movie created successfully',
            'data'    => new MovieResource($movie),
        ], 201);
    }
    

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        $movieData = $this->movie_service->getMovie($movie);

        return response()->json([
            'message' => 'Ge Movie SuccessFUlly',
            'movie'   => new MovieResource($movieData),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MovieRequest $request, Movie $movie): JsonResponse
    {
        $Updatedmovie = $this->movie_service->updateMovie($movie, $request->validated());

        return response()->json([
            'message' => 'Data Updated SuccessFully',
            'movie'   => new MovieResource($Updatedmovie),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie): JsonResponse
    {
        $this->movie_service->deleteMovie($movie);

        return response()->json([
            'message' => 'Successfully Delete Movie',
        ], 200);
    }
}
