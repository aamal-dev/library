<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\BookStockOperationType;
use App\Models\Book;

class StoreBookStockOperationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // عدلها إذا عندك صلاحيات
    }

    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1'],
            'type' => ['required', Rule::enum(BookStockOperationType::class)],
            'remove_from_remaining' => ['sometimes', 'boolean'],
            'book_id' => ['required', 'exists:books,id'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'remove_from_remaining' => $this->boolean('remove_from_remaining'),
        ]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {

            if (!$this->book_id || !$this->quantity || !$this->type) {
                return;
            }

            $book = Book::find($this->book_id);

            if (!$book) {
                return;
            }

            if ($this->type === BookStockOperationType::DESTROY->value) {

                if ($book->total_copies < $this->quantity) {
                    $validator->errors()->add(
                        'quantity',
                        'Cannot destroy more than total copies.'
                    );
                }

                if ($this->remove_from_remaining &&
                    $book->stock < $this->quantity) {

                    $validator->errors()->add(
                        'quantity',
                        'Cannot remove more than stock quantity.'
                    );
                }
            }
        });
    }
}