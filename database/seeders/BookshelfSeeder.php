<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bookshelf;

class BookshelfSeeder extends Seeder
{
    public function run(): void
    {
        Bookshelf::create([
            'code' => 'A1',
            'name' => 'Rak A1'
        ]);

        Bookshelf::create([
            'code' => 'B1',
            'name' => 'Rak B1'
        ]);
    }
}