<?php

namespace Database\Seeders;

use App\Models\PatrolCategory;
use Illuminate\Database\Seeder;

class PatrolCategorySeeder extends Seeder
{
    /**
     * Seed patrol finding categories under group STOP 6:
     * A, B, C, D, E, F, 2S, ENV.
     * Official descriptive labels for A-F are still pending confirmation.
     */
    public function run(): void
    {
        $categories = [
            ['code' => 'A', 'group_name' => 'STOP 6', 'name' => 'A', 'sort_order' => 1],
            ['code' => 'B', 'group_name' => 'STOP 6', 'name' => 'B', 'sort_order' => 2],
            ['code' => 'C', 'group_name' => 'STOP 6', 'name' => 'C', 'sort_order' => 3],
            ['code' => 'D', 'group_name' => 'STOP 6', 'name' => 'D', 'sort_order' => 4],
            ['code' => 'E', 'group_name' => 'STOP 6', 'name' => 'E', 'sort_order' => 5],
            ['code' => 'F', 'group_name' => 'STOP 6', 'name' => 'F', 'sort_order' => 6],
            ['code' => '2S', 'group_name' => 'STOP 6', 'name' => '2S', 'sort_order' => 7],
            ['code' => 'ENV', 'group_name' => 'STOP 6', 'name' => 'Environment', 'sort_order' => 8],
        ];

        foreach ($categories as $category) {
            PatrolCategory::updateOrCreate(
                ['code' => $category['code']],
                [
                    'group_name' => $category['group_name'],
                    'name' => $category['name'],
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ],
            );
        }
    }
}
