<?php

namespace Database\Factories;
use App\Models\Thread;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Category;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Thread>
 */
class ThreadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Thread::class;
    public function definition(): array
    {
        return [
           'title' => $this->faker->sentence(),
           'category_id' => Category::inRandomOrder()->first()->id,
           'description' => $this->faker->paragraph(), 
           'image' => null,
           'user_id' => User::factory(),
        ];
    }
}
