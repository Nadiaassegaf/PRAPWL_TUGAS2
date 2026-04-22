<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use App\Models\Bookshelf;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::first();
        $bookshelf = Bookshelf::first();

        if ($category && $bookshelf) {

            Book::create([
                'title' => 'Pemrograman Laravel',
                'author' => 'Andi',
                'year' => '2024',
                'publisher' => 'Informatika',
                'city' => 'Jakarta',
                'cover' => 'default.jpg',
                'category_id' => $category->id,
                'bookshelf_id' => $bookshelf->id
            ]);

        }
    }
}