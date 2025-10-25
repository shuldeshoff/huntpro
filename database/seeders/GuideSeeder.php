<?php

namespace Database\Seeders;

use App\Models\Guide;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $guides = [
            [
                'name' => 'Иван Петров',
                'experience_years' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Алексей Сидоров',
                'experience_years' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Дмитрий Козлов',
                'experience_years' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Сергей Морозов',
                'experience_years' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Николай Васильев',
                'experience_years' => 20,
                'is_active' => false, // Неактивный гид для демонстрации
            ],
        ];

        foreach ($guides as $guide) {
            Guide::create($guide);
        }

        $this->command->info('Guides seeded successfully!');
    }
}

