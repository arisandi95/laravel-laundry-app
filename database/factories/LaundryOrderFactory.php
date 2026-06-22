<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LaundryOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_number' => fake()->unique()->regexify('ORD-[0-9]{6}'),
            'user_id' => 1,
            'customer_id' => 1,
            'service_type' => fake()->randomElement(['cuci', 'setrika', 'komplit', 'express']),
            'total_weight_or_qty' => fake()->randomFloat(2, 1, 20),
            'order_date' => fake()->date(),
            'estimated_completion_date' => fake()->date(),
            'pickup_type' => fake()->randomElement(['ambil_di_toko', 'antar', 'jemput']),
            'notes' => fake()->sentence(),
            'status' => fake()->randomElement(['baru', 'diproses', 'siap_diambil', 'sedang_diantar', 'selesai', 'dibatalkan']),
            'subtotal' => fake()->randomFloat(2, 10000, 200000),
            'tax' => fake()->randomFloat(2, 1000, 20000),
            'discount' => 0,
            'total_amount' => fake()->randomFloat(2, 10000, 220000),
            'pickup_address' => fake()->address(),
            'delivery_status' => fake()->randomElement(['pending', 'dispatched', 'delivered']),
        ];
    }
}