<?php
namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\Book;
use App\Models\Bill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::pluck('id')->toArray();
        $bills = Bill::pluck('id')->toArray();

        $heavyBooks = collect($books)->random(7); 

        // 300 عملية عشوائية
        for ($i = 0; $i < 300; $i++) {

            $bookId = rand(1, 10) <= 7
                ? $heavyBooks->random()   // 70% احتمال من الكتب الثقيلة
                : collect($books)->random();

            $deliveredAt = Carbon::now()->subDays(rand(1, 60));
            $dueDate = (clone $deliveredAt)->addDays(7);
            $returned = rand(0, 1);

            Transaction::create([
                'bill_id' => collect($bills)->random(),
                'book_id' => $bookId,
                'price' => rand(10, 50),
                'mortgage' => rand(20, 100),
                'extra_price' => rand(0, 10),
                'delivered_at' => $deliveredAt,
                'due_date' => $dueDate,
                'returned_at' => $returned ? now() : null,
                'customer_return_amount' => $returned ? rand(5, 100) : null,
                'status' => $returned
                    ? 'returned'
                    : (now()->greaterThan($dueDate) ? 'expired' : 'received'),
            ]);
        }
    }
}