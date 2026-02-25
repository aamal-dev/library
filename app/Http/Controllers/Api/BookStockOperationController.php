<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BookStockService;
use App\Http\Requests\StoreBookStockOperationRequest;

class BookStockOperationController extends Controller
{
    public function store(StoreBookStockOperationRequest $request, BookStockService $service)
    {
        $stockOperation = $service->handle($request->validated());

        return apiSuccess( 'Stock operation completed.' , $stockOperation);
    }
}
