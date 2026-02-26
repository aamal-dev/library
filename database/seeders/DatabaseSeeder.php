<?php

namespace Database\Seeders;

use App\Models\Author;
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
        $this->call([CategorySeeder::class,   UserSeeder::class]);
        $this->call(SettingSeeder::class);

        $authors = Author::factory()->count(20)->create();        

        Book::factory()
            ->count(30)
            ->create()
            ->each(function ($book) use ($authors) {
                $book->authors()->attach(
                    $authors->random(rand(1, 3))->pluck('id')
                );
            });

        $book = [
            "ISBN" => "1112223334445",
            "title" => "تيسير الأمور في ملء القدور",
            "price" => 1,
            "mortgage" => 10,
            "category_id" => 5,
        ];
        Book::create($book);
        
        $this->call(BillSeeder::class);
        $this->call(TransactionSeeder::class);
    }
}
