<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        // Demo ratings for testing: these are synthetic data, not copied from or sourced from any real review website.
        Rating::query()->delete();

        $demoUsers = [];

        for ($index = 1; $index <= 40; $index++) {
            $demoUsers[] = User::updateOrCreate(
                ['email' => sprintf('demo-reader-%02d@example.test', $index)],
                [
                    'name' => sprintf('Demo Reader %02d', $index),
                    'password' => Hash::make('password'),
                    'role' => 'member',
                ],
            );
        }

        foreach (Book::withCount('ratings')->get() as $book) {
            $ratingCount = 8 + (($book->id * 7) % 33);

            for ($index = 0; $index < $ratingCount; $index++) {
                $user = $demoUsers[$index % count($demoUsers)];
                $weightedRoll = (($book->id * 11 + $index * 7) % 20);

                if ($weightedRoll < 10) {
                    $rating = 5;
                } elseif ($weightedRoll < 16) {
                    $rating = 4;
                } elseif ($weightedRoll < 19) {
                    $rating = 3;
                } else {
                    $rating = 2;
                }

                Rating::updateOrCreate([
                    'book_id' => $book->id,
                    'user_id' => $user->id,
                ], [
                    'rating' => $rating,
                ]);
            }
        }
    }
}
