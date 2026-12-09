<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movies = [
            [
                'title' => 'Inception',
                'director' => 'Christopher Nolan',
                'casts' => ['Leonardo DiCaprio', 'Joseph Gordon-Levitt', 'Elliot Page'],
                'release_date' => '2010-07-16',
                'budget' => 160000000,
                'revenue' => 836800000,
                'ratings' => 8.8,
            ],
            [
                'title' => 'Interstellar',
                'director' => 'Christopher Nolan',
                'casts' => ['Matthew McConaughey', 'Anne Hathaway', 'Jessica Chastain'],
                'release_date' => '2014-11-07',
                'budget' => 165000000,
                'revenue' => 731000000,
                'ratings' => 8.7,
            ],
            [
                'title' => 'Parasite',
                'director' => 'Bong Joon-ho',
                'casts' => ['Song Kang-ho', 'Lee Sun-kyun', 'Cho Yeo-jeong'],
                'release_date' => '2019-05-30',
                'budget' => 11400000,
                'revenue' => 262600000,
                'ratings' => 8.5,
            ],
            [
                'title' => 'The Dark Knight',
                'director' => 'Christopher Nolan',
                'casts' => ['Christian Bale', 'Heath Ledger', 'Aaron Eckhart'],
                'release_date' => '2008-07-18',
                'budget' => 185000000,
                'revenue' => 1006000000,
                'ratings' => 9.0,
            ],
            [
                'title' => 'Spirited Away',
                'director' => 'Hayao Miyazaki',
                'casts' => ['Rumi Hiiragi', 'Miyu Irino', 'Mari Natsuki'],
                'release_date' => '2001-07-20',
                'budget' => 19000000,
                'revenue' => 395800000,
                'ratings' => 8.6,
            ],
            [
                'title' => 'Dune: Part Two',
                'director' => 'Denis Villeneuve',
                'casts' => ['Timothee Chalamet', 'Zendaya', 'Rebecca Ferguson'],
                'release_date' => '2024-03-01',
                'budget' => 190000000,
                'revenue' => 714400000,
                'ratings' => 8.5,
            ],
            [
                'title' => 'Everything Everywhere All at Once',
                'director' => 'Daniel Kwan, Daniel Scheinert',
                'casts' => ['Michelle Yeoh', 'Stephanie Hsu', 'Ke Huy Quan'],
                'release_date' => '2022-03-25',
                'budget' => 25000000,
                'revenue' => 143400000,
                'ratings' => 7.8,
            ],
            [
                'title' => 'Oppenheimer',
                'director' => 'Christopher Nolan',
                'casts' => ['Cillian Murphy', 'Emily Blunt', 'Robert Downey Jr.'],
                'release_date' => '2023-07-21',
                'budget' => 100000000,
                'revenue' => 975600000,
                'ratings' => 8.3,
            ],
            [
                'title' => 'Spider-Man: Across the Spider-Verse',
                'director' => 'Joaquim Dos Santos',
                'casts' => ['Shameik Moore', 'Hailee Steinfeld', 'Oscar Isaac'],
                'release_date' => '2023-06-02',
                'budget' => 100000000,
                'revenue' => 690500000,
                'ratings' => 8.6,
            ],
            [
                'title' => 'The Shawshank Redemption',
                'director' => 'Frank Darabont',
                'casts' => ['Tim Robbins', 'Morgan Freeman', 'Bob Gunton'],
                'release_date' => '1994-09-23',
                'budget' => 25000000,
                'revenue' => 73300000,
                'ratings' => 9.3,
            ],
            [
                'title' => 'Whiplash',
                'director' => 'Damien Chazelle',
                'casts' => ['Miles Teller', 'J.K. Simmons', 'Melissa Benoist'],
                'release_date' => '2014-10-10',
                'budget' => 3300000,
                'revenue' => 49000000,
                'ratings' => 8.5,
            ],
            [
                'title' => 'Avengers: Endgame',
                'director' => 'Anthony Russo, Joe Russo',
                'casts' => ['Robert Downey Jr.', 'Chris Evans', 'Scarlett Johansson'],
                'release_date' => '2019-04-26',
                'budget' => 356000000,
                'revenue' => 2799000000,
                'ratings' => 8.4,
            ],
            [
                'title' => 'The Godfather',
                'director' => 'Francis Ford Coppola',
                'casts' => ['Marlon Brando', 'Al Pacino', 'James Caan'],
                'release_date' => '1972-03-24',
                'budget' => 6000000,
                'revenue' => 250300000,
                'ratings' => 9.2,
            ],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}
