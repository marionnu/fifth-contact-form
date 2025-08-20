<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Contact;
use App\Models\User;
use App\Models\Category;

class ContactFactory extends Factory
{

    protected $model = Contact::class;

    public function definition(): array
    {
        $gender = $this->faker->randomElement([1, 2, 3]);

        return [
            'category_id' => Category::inRandomOrder()->value('id') ?? 1,
            'first_name'  => $this->faker->firstName(),
            'last_name'   => $this->faker->lastName(),
            'gender'      => $gender,
            'email'       => $this->faker->unique()->safeEmail(),
            'tel'         => $this->faker->numerify('0##########'),
            'address'     => $this->faker->address(),
            'building'    => $this->faker->secondaryAddress(),
            'detail'      => $this->faker->realText(60),
        ];
    }
}
