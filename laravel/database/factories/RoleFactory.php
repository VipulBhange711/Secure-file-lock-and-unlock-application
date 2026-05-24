<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RoleFactory extends Factory
{
    protected $model = Role::class;

    public function definition(): array
    {
        $name = fake()->unique()->slug(2);

        return [
            'name' => Str::lower($name),
            'display_name' => Str::title(str_replace('-', ' ', $name)),
        ];
    }
}

