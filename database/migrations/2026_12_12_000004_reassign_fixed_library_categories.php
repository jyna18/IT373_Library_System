<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $categories = ['Horror', 'Romance', 'Fiction', 'Adventure', 'Fantasy', "Children's Reading", 'Action'];

        foreach ($categories as $name) {
            DB::table('categories')->insertOrIgnore(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }

        $assignments = [
            'Fiction' => [
                'El Filibusterismo', 'Noli Me Tangere', 'The Great Gatsby', '1984', 'Animal Farm',
                'Brave New World', 'Fahrenheit 451', 'To Kill a Mockingbird', 'The Catcher in the Rye',
                'Great Expectations', 'Crime and Punishment', 'The Adventures of Sherlock Holmes',
                'Les Miserables', 'A Tale of Two Cities',
            ],
            'Romance' => ['Pride and Prejudice', 'Jane Eyre', 'Wuthering Heights', 'Emma', 'Sense and Sensibility', 'Persuasion'],
            'Adventure' => ['The Alchemist', 'Treasure Island', 'Moby-Dick', 'Robinson Crusoe', 'Around the World in Eighty Days', 'Journey to the Center of the Earth'],
            'Fantasy' => ["Harry Potter and the Sorcerer's Stone", 'The Hobbit', "Alice's Adventures in Wonderland", 'Through the Looking-Glass', 'The Wonderful Wizard of Oz', 'Peter Pan', 'Grimms\' Fairy Tales'],
            "Children's Reading" => ['The Little Prince', 'The Wind in the Willows', 'Heidi', 'Anne of Green Gables', 'The Jungle Book', 'Pinocchio'],
            'Horror' => ['Frankenstein', 'Dracula', 'The Picture of Dorian Gray', 'The Strange Case of Dr Jekyll and Mr Hyde', 'The Legend of Sleepy Hollow'],
            'Action' => ['The Three Musketeers', 'The Count of Monte Cristo', 'Ivanhoe', "King Solomon's Mines", 'The Last of the Mohicans'],
        ];

        foreach ($assignments as $categoryName => $titles) {
            $categoryId = DB::table('categories')->where('name', $categoryName)->value('id');

            foreach ($titles as $title) {
                DB::table('books')->where('title', $title)->update(['category_id' => $categoryId]);
            }
        }

        DB::table('books')->where('title', 'Clean Code')->update([
            'featured' => false,
            'is_public_domain' => false,
        ]);
    }

    public function down(): void
    {
    }
};
