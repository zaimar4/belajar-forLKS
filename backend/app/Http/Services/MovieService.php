<?php

namespace App\Http\Services;

use App\Models\Movie;
use Illuminate\Pagination\LengthAwarePaginator;

class MovieService {
    public function getAllMovie(int $perPage = 10, array $filters =[]) : LengthAwarePaginator {
        $query= Movie::query();

        $query->when($filters['search'] ?? null, function ($q, $search) {
    $q->where(function ($sub) use ($search) {
        $sub->where('title', 'like', "%{$search}%")
            ->orWhere('slug', 'like', "%{$search}%")
            ->orWhere('id', 'like', "%{$search}%");
    });
});

        return $query->latest()->paginate($perPage)->withQueryString();
        }
    
    public function CreateMovie(array $data) : Movie{
        $payload = [
            'title'        => $data['title'],
            'synopsis'     => $data['synopsis'] ?? null,
            'director'     => $data['director'],
            'casts'        => $data['casts'] ?? null,
            'release_date' => $data['release_date'],
            'budget'       => $data['budget'],
            'revenue'      => $data['revenue'],
            'ratings'      => $data['ratings'] ?? null,
        ];

        if (isset($data['thumbnail'])) {
            $payload['thumbnail'] = $data['thumbnail'];
        }

        return Movie::create($payload);
    }

    public function updateMovie(Movie $movie, array $data) : Movie{
        $movie->update($data);
        return $movie->fresh();
    }

    public function getMovie(Movie $movie) : Movie{
        return $movie;
    }
    public function deleteMovie(Movie $movie) : bool {
        return $movie->delete();
    }
}