<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    protected $model = Member::class;

    public function definition(): array
    {
        $daftar = $this->faker->dateTimeBetween('-1 year', 'now');

        return [
            'nama'              => $this->faker->name(),
            'email'             => $this->faker->unique()->safeEmail(),
            'no_hp'             => '08' . $this->faker->numerify('##########'),
            'alamat'            => $this->faker->address(),
            'jenis_kelamin'     => $this->faker->randomElement(['L', 'P']),
            'tanggal_lahir'     => $this->faker->dateTimeBetween('-45 years', '-17 years'),
            'tanggal_daftar'    => $daftar,
            'tanggal_expired'   => (clone $daftar)->modify('+1 year'),
            'jenis_membership'  => $this->faker->randomElement(['harian', 'bulanan', 'tahunan']),
            'status'            => $this->faker->randomElement(['aktif', 'aktif', 'aktif', 'nonaktif', 'expired']),
        ];
    }
}
