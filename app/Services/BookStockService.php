<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookStockOperation;
use App\Enums\BookStockOperationType;
use Illuminate\Support\Facades\DB;
use DomainException;

class BookStockService
{
    public function handle(array $data): BookStockOperation
    {
        return DB::transaction(function () use ($data) {

            $book = Book::lockForUpdate()->findOrFail($data['book_id']);

            $quantity = $data['quantity'];

            $type = BookStockOperationType::from($data['type']);

            $removeFromRemaining = $data['remove_from_remaining'] ?? false;

            if ($type === BookStockOperationType::ADD) {

                $book->increment('total_copies', $quantity);
                $book->increment('stock', $quantity);
            } elseif ($type === BookStockOperationType::DESTROY) {
                if ($book->total_copies < $quantity) {
                    throw new DomainException('Cannot destroy more than total copies.');
                }

                $book->decrement('total_copies', $quantity);

                if ($removeFromRemaining) {

                    if ($book->stock < $quantity) {
                        throw new DomainException('Cannot remove more than remaining stock.');
                    }

                    $book->decrement('stock', $quantity);
                }
            }

            return BookStockOperation::create($data);
        });
    }
}
