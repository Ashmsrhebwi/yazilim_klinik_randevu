<?php

namespace Database\Factories;

use App\Models\Provider;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Provider>
 */
class ProviderFactory extends Factory
{
    /** @var list<string> */
    private static array $specializations = [
        'Kardiyoloji',
        'Diş Hekimliği',
        'Genel Cerrahi',
        'Göz Hastalıkları',
        'Dahiliye',
        'Çocuk Sağlığı',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('tr_TR');

        $city = $faker->city();
        $familyName = $faker->lastName();
        $modifiers = ['Aile Sağlığı', 'Uzmanlık Merkezi', 'Polikliniği', 'Tıp Merkezi'];

        return [
            'user_id' => User::factory()->provider(),
            'specialization' => $faker->randomElement(self::$specializations),
            'clinic_name' => sprintf(
                '%s %s %s',
                mb_convert_case((string) $familyName, MB_CASE_TITLE, 'UTF-8'),
                mb_convert_case((string) $city, MB_CASE_TITLE, 'UTF-8'),
                $faker->randomElement($modifiers)
            ),
            'description' => $faker->optional(0.9)->sentence(12),
        ];
    }
}
