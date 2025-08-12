<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{

    public function definition()
    {
        return [
            'last_name'   => $this->faker->lastName,
            'first_name'  => $this->faker->firstName,
            'gender'      => $this->faker->numberBetween(1, 3),
            'email'       => $this->faker->safeEmail,
            'tel'         => $this->faker->numerify('0##-####-####'),
            'address'     => $this->faker->address,
            'building'    => $this->faker->optional()->word,
            'category_id' => $this->faker->numberBetween(1, 5), // categoriesに合わせる
            'detail'      => $this->faker->realText(50),
        ];
    }
}
