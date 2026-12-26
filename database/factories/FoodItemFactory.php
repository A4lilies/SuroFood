<?php

namespace Database\Factories;

use App\Models\FoodItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FoodItem>
 */
class FoodItemFactory extends Factory
{
    protected $model = FoodItem::class;

    public function definition(): array
    {
        $offerType = fake()->randomElement(['discount', 'donation']);
        $normalPrice = $offerType === 'donation' ? 0 : fake()->numberBetween(18000, 65000);
        $discountPrice = $offerType === 'donation'
            ? 0
            : (int) round($normalPrice * fake()->randomElement([0.4, 0.5, 0.6]), -3);

        return [
            'user_id' => User::query()->where('role', 'mitra')->inRandomOrder()->value('id') ?? User::factory(),
            'offer_type' => $offerType,
            'name' => fake()->randomElement([
                'Paket Nasi Campur Suroboyo',
                'Roti Manis Sisa Bakery',
                'Box Dimsum Kukus',
                'Salad Buah Segar',
                'Risol Mayo Isi 5',
            ]),
            'category' => fake()->randomElement(['Makanan Berat', 'Bakery', 'Snack', 'Minuman']),
            'description' => fake()->sentence(8),
            'normal_price' => $normalPrice,
            'discount_price' => $discountPrice,
            'stock' => fake()->numberBetween(2, 15),
            'district' => fake()->randomElement(['Gubeng', 'Wonokromo', 'Rungkut', 'Tegalsari', 'Sukolilo']),
            'pickup_address' => fake()->streetAddress() . ', Surabaya',
            'pickup_window' => '19:30 - 21:00 WIB',
            'best_before' => now()->addHours(fake()->numberBetween(3, 12)),
            'image_path' => null,
            'status' => 'available',
        ];
    }
}
