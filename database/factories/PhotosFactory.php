<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Photos>
 */
class PhotosFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */


     
    public function definition(): array
    {

        return [
            'PhotosName' =>$this->faker->randomElement($this->photos()),
            // 'id_product'=>$this->faker->numberBetween(1,20),
            'isMain'=>null,
            // 'isMain'=>
        ];
    }

    public function photos(){
        $array = [
            "dummy/produk/gitar (1).jpg",
            "dummy/produk/gitar (2).jpg",
            "dummy/produk/gitar (3).jpg",
            "dummy/produk/gitar (4).jpg",
            "dummy/produk/gitar (5).jpg",
            "dummy/produk/gitar (6).jpg",
            "dummy/produk/gitar (7).jpg",
            "dummy/produk/gitar (8).jpg",
            "dummy/produk/gitar (9).jpg",
            "dummy/produk/gitar (10).jpg",
        ];

        return($array);
    }
}
