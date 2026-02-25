<?php

namespace App\Enums;

enum BookStockOperationType: string
{
    case ADD = 'add';
    case DESTROY = 'destroy';
}
