<?php
namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class BillSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::pluck('id')->toArray();

        // إنشاء 150 فاتورة وهمية
        for ($i = 0; $i < 150; $i++) {

            $isPaid = rand(0, 1);

            Bill::create([
                'customer_id' => collect($customers)->random(),
                'total_price' => rand(20, 500),
                'status' => $isPaid ? 'paid' : 'unpaid',
                'payment_method' => $isPaid
                    ? (rand(0,1) ? 'cash' : 'online')
                    : 'cash', // غالباً غير مدفوعة نقداً
            ]);
        }
    }
}