<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Staff>
 */
class StaffFactory extends Factory
{
    protected $model = Staff::class;

    public function definition(): array
    {
        $roles = [
            'Front Desk Agent',
            'Housekeeping Attendant',
            'Housekeeping Supervisor',
            'Maintenance Technician',
            'Concierge',
            'Night Auditor',
            'F&B Server',
            'Chef',
            'General Manager',
            'Assistant Manager',
        ];

        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'department_id' => Department::factory(),
            'role' => $this->faker->randomElement($roles),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phonenumber(),
            'hire_date' => $this->faker->dateTimeBetween('-8 years', 'now'),
            'salary' => $this->faker->randomFloat(2, 28000, 95000),
            'is_active' => $this->faker->boolean(90),
        ];
    }

    /**
     * Indicate that the staff member is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Assign a specific role.
     */
    public function role(string $role): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => $role,
        ]);
    }
}