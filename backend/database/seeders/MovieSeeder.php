<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Movie::truncate();
        Schema::enableForeignKeyConstraints();

        $movies = [
            [
                'title'        => 'Interstellar Horizon',
                'thumbnail'    => 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&w=800&q=80',
                'synopsis'     => 'A team of explorers travels through a newly discovered wormhole in space to ensure humanity\'s survival.',
                'director'     => 'Christopher Nolan',
                'casts'        => ['Matthew McConaughey', 'Anne Hathaway', 'Jessica Chastain'],
                'release_date' => '2024-11-07',
                'budget'       => 165000000,
                'revenue'      => 701700000,
                'ratings'      => 8.7,
            ],
            [
                'title'        => 'Neon Tokyo Drift',
                'thumbnail'    => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?auto=format&fit=crop&w=800&q=80',
                'synopsis'     => 'An underground street racer in futuristic Tokyo uncovers a corporate conspiracy while fighting for the championship.',
                'director'     => 'Denis Villeneuve',
                'casts'        => ['Ryan Gosling', 'Ana de Armas', 'Harrison Ford'],
                'release_date' => '2025-02-14',
                'budget'       => 150000000,
                'revenue'      => 420000000,
                'ratings'      => 8.2,
            ],
            [
                'title'        => 'The Silent Forest',
                'thumbnail'    => 'https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=800&q=80',
                'synopsis'     => 'A young girl wanders into a mystical forest inhabited by spirits and must find the courage to return home.',
                'director'     => 'Hayao Miyazaki',
                'casts'        => ['Rumi Hiiragi', 'Miyu Irino', 'Mari Natsuki'],
                'release_date' => '2024-07-20',
                'budget'       => 45000000,
                'revenue'      => 395800000,
                'ratings'      => 8.6,
            ],
            [
                'title'        => 'Midnight Cinema',
                'thumbnail'    => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=800&q=80',
                'synopsis'     => 'Two ambitious artists chasing their dreams in Los Angeles cross paths in a story of love, jazz, and sacrifice.',
                'director'     => 'Damien Chazelle',
                'casts'        => ['Emma Stone', 'Miles Teller', 'J.K. Simmons'],
                'release_date' => '2025-05-01',
                'budget'       => 30000000,
                'revenue'      => 446000000,
                'ratings'      => 8.4,
            ],
            [
                'title'        => 'Oceanic Abyss',
                'thumbnail'    => 'https://images.unsplash.com/photo-1518837695005-2083093ee35b?auto=format&fit=crop&w=800&q=80',
                'synopsis'     => 'A deep-sea research crew encounters an ancient, bioluminescent civilization hidden miles beneath the ocean floor.',
                'director'     => 'James Cameron',
                'casts'        => ['Sam Worthington', 'Zoe Saldana', 'Sigourney Weaver'],
                'release_date' => '2025-12-18',
                'budget'       => 250000000,
                'revenue'      => 1200000000,
                'ratings'      => 8.0,
            ],
            [
                'title'        => 'Cyberpunk Shadows',
                'thumbnail'    => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80',
                'synopsis'     => 'A rogue hacker discovers a hidden layer of reality inside a global neural network and sparks a digital rebellion.',
                'director'     => 'Lana Wachowski',
                'casts'        => ['Keanu Reeves', 'Carrie-Anne Moss', 'Laurence Fishburne'],
                'release_date' => '2026-01-10',
                'budget'       => 120000000,
                'revenue'      => 580000000,
                'ratings'      => 8.5,
            ],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}
