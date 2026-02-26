<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\File;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    private function generateTitle(): string
    {
        $prefixes = [
            'مدخل إلى',
            'أساسيات',
            'دليل',
            'المرجع الشامل في',
            'احتراف',
            'مبادئ',
            'تطبيقات',
        ];

        $domains = [
            'البرمجة',
            'تطوير الويب',
            'هندسة البرمجيات',
            'الذكاء الاصطناعي',
            'قواعد البيانات',
            'أمن المعلومات',
            'تحليل البيانات',
            'الخوارزميات',
            'تطوير التطبيقات',
        ];

        $suffixes = [
            '',
            'الحديثة',
            'المتقدمة',
            'العملية',
            'باستخدام Laravel',
            'باستخدام PHP',
            'في المشاريع الحقيقية',
        ];

        return fake()->randomElement($prefixes) . ' '
            . fake()->randomElement($domains) . ' '
            . fake()->randomElement($suffixes);
    }

    private function copyFile()
    {
        $source = public_path('seeder/book-images');
        $destination = storage_path('app/public/book-images');

        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $files = File::files($source);

        foreach ($files as $file) {
            File::copy(
                $file->getRealPath(),
                $destination . '/' . $file->getFilename()
            );
        }
    }
    private $bookImages = [
        'cover1.jpeg',
        'cover2.jpeg',
        'cover3.jpeg',
        'cover4.jpeg',
        'cover5.jpeg',
        'cover6.jpeg',
        'cover7.jpeg',
        'cover8.jpeg',
        'cover9.jpeg',
        'cover10.jpeg',
    ];

    public function definition(): array
    {
        $this->copyFile();
        $totalCopies = $this->faker->numberBetween(1, 20);
        return [
            'ISBN' => $this->faker->isbn13(),
            'title' => $this->generateTitle(),
            'price' => $this->faker->randomFloat(2, 0, 99),
            'mortgage' => $this->faker->randomFloat(2, 0, 9999),
            'authorship_date' => $this->faker->optional()->date(),

            'pages' => $this->faker->numberBetween(50, 1000),
            'borrow_duration' => $this->faker->numberBetween(7, 30), // 7-30 days
            'total_copies' => $totalCopies,
            'stock' => $this->faker->numberBetween(0, $totalCopies),
            'category_id' => Category::all()->random()->id,
            'cover' => collect($this->bookImages)->random(),
        ];
    }
}
