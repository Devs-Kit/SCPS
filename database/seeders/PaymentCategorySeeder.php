<?php

namespace Database\Seeders;

use App\Models\PaymentCategory;
use Illuminate\Database\Seeder;

class PaymentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Capital Build-up',
                'token_price' => 20, // 20 tokens = ₱100
                'description' => 'Capital build-up fee',
                'is_active' => true,
            ],
            [
                'name' => 'Membership',
                'token_price' => 10, // 10 tokens = ₱50
                'description' => 'Membership fee',
                'is_active' => true,
            ],
            [
                'name' => 'Absent on Event',
                'token_price' => 5, // 5 tokens = ₱25
                'description' => 'Penalty for absence on event',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            PaymentCategory::create($category);
        }
    }
}
