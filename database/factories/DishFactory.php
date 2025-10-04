<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dish>
 */
class DishFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $this->faker->addProvider(new \FakerRestaurant\Provider\fr_FR\Restaurant($this->faker));
        $this->faker->addProvider(new \Xvladqt\Faker\LoremFlickrProvider($this->faker));

        return [
            'title' => $this->faker->foodName(),
            'recipe' => $this->faker->text(2048),
            'likes' => $this->faker->randomNumber(),
            'image' => function () {
                $imageUrl = $this->faker->imageUrl(640, 480, ['title']);
                $fileName = 'images/' . $this->faker->foodName() . '.jpg';
                Storage::disk('public')->put($fileName, $imageUrl);

                return $fileName;
            },
            'liked' => false,
            'user_id' => function () {
                if (is_null(User::class)) {
                    return User::create([
                        'name' => $this->faker->firstName(),
                        'email' => $this->faker->unique()->safeEmail(),
                        'password' => Hash::make('password'),
                    ]);
                }
                else {
                    return User::inRandomOrder()->first()->id;
                }
            },
        ];
    }
}
