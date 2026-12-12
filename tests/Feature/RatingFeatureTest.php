<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RatingFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function makeBook(): Book
    {
        return Book::create([
            'title' => 'Test Book',
            'author' => 'Test Author',
            'year' => 2026,
            'featured' => true,
            'is_public_domain' => true,
        ]);
    }

    public function test_a_user_can_rate_a_book_once(): void
    {
        $user = User::factory()->create();
        $book = $this->makeBook();

        $response = $this->actingAs($user)->post(route('books.rate', $book), ['rating' => 5]);

        $response->assertRedirect();
        $this->assertDatabaseHas('ratings', [
            'book_id' => $book->id,
            'user_id' => $user->id,
            'rating' => 5,
        ]);
        $this->assertSame(1, Rating::where('book_id', $book->id)->count());
    }

    public function test_rating_again_updates_the_existing_rating(): void
    {
        $user = User::factory()->create();
        $book = $this->makeBook();

        $this->actingAs($user)->post(route('books.rate', $book), ['rating' => 2]);
        $this->actingAs($user)->post(route('books.rate', $book), ['rating' => 4]);

        $this->assertDatabaseHas('ratings', [
            'book_id' => $book->id,
            'user_id' => $user->id,
            'rating' => 4,
        ]);
        $this->assertSame(1, Rating::where('book_id', $book->id)->where('user_id', $user->id)->count());
    }

    public function test_invalid_ratings_are_rejected(): void
    {
        $user = User::factory()->create();
        $book = $this->makeBook();

        $this->actingAs($user)
            ->post(route('books.rate', $book), ['rating' => 6])
            ->assertSessionHasErrors('rating');

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_average_rating_rounds_to_the_nearest_half(): void
    {
        $book = $this->makeBook();
        $users = User::factory()->count(4)->create();

        foreach ($users as $index => $user) {
            Rating::create([
                'book_id' => $book->id,
                'user_id' => $user->id,
                'rating' => [3, 3, 4, 3][$index],
            ]);
        }

        $book->loadAvg('ratings', 'rating')->loadCount('ratings');

        $this->assertSame(3.5, $book->average_rating);
        $this->assertSame(4, $book->ratings_count);
    }
}
