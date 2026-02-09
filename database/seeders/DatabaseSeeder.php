<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Review;
use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        //System Admin Login
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@pageturner.com',
            'role' => 'admin',
        ]);

        // Create 10 users
        $customers = User::factory(10)->create([
            'role' => 'customer'
        ]);

        $categories = Category::factory(8)->create();

        // Create Book for each category
        $categories->each(function ($category) {

            // for each  category, create 5 Books
            Book::factory(5)->create([
                'category_id' => $category->id
            ]);
        });

        // Get All Books
        $books = Book::all();

        // Loop Through every Customer
        $customers->each(function ($customer) use ($books) {

            // Each Customer reviews 3-5 random books
            $books->random(rand(3,5))->each(function($book) use ($customer) {
                Review::factory()->create([
                    'user_id' => $customer->id,
                    'book_id' => $book->id,
                ]);
            });
        });


    }
}
