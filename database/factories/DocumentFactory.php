<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'         => $this->faker->sentence(3),
            'description'   => $this->faker->paragraph(),
            'file_name'     => $this->faker->word() . '.pdf',
            'file_path'     => 'documents/seed_test_file.pdf', 
            'file_type'     => 'pdf',
            'file_size'     => $this->faker->numberBetween(1024, 10485760),
            // This picks a random ID from existing seeded categories/depts
            'category_id'   => \App\Models\DocumentCategory::inRandomOrder()->first()->id,
            'department_id' => \App\Models\Department::inRandomOrder()->first()->id,
            'uploaded_by'   => \App\Models\User::inRandomOrder()->first()->id,
            'access_level'  => $this->faker->randomElement(['Public', 'Internal', 'Confidential']),
        ];
    }
}
