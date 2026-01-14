<?php

namespace Database\Seeders;

use App\Models\category_product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Products;
use App\Models\Photos;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Products::factory(30)->create();
        // Products::factory(10)->create()->each(function ($product) {
        //     $product->save();
        //     $photos = Photos::factory()->count(3)->create([
        //         'id_product' => $product->id
        //     ]);
    
        //     $mainPhoto = $photos->random();
        //     $product->mainPhoto = $mainPhoto->id;
        //     $product->save();
        // });

        foreach($products as $product){
            $photos = Photos::factory()->count(3)->create([
                
                'PhotosName' => fake()->randomElement($this->photos_produk()),
                'id_product' => $product->id_product
            ]);
            $photos[0]->isMain = 1;
            $photos[0]->save();
            // dd($photos[0]);
            $mainPhoto = $photos[0]->id_photo;
            // dd($mainPhoto);
            // 'mainPhoto' => $mainPhoto;
            $product->mainPhoto = $mainPhoto;
            // $product->forceFill([
            //     'mainPhoto' => $mainPhoto
            // ])->save();
            $product->save();

            category_product::factory()->create([
                'id_product'=>$product->id_product,
            ]);
        }

        $Parts = Products::where('type', 'Part')->get();
        // dd($Parts);
        foreach($Parts as $Part){
            $photos = Photos::factory()->count(1)->create([
                'PhotosName' => fake()->randomElement($this->photos_part()),
                'id_product' => $Part->id_product
            ]);
            $photos[0]->isMain = 1;
            $photos[0]->save();
            // dd($photos[0]);
            $mainPhoto = $photos[0]->id_photo;
            // dd($mainPhoto);
            // 'mainPhoto' => $mainPhoto;
            $Part->mainPhoto = $mainPhoto;
            // $product->forceFill([
            //     'mainPhoto' => $mainPhoto
            // ])->save();
            $Part->save();
        }

        // $product = Products::factory()->make();
        // $product->save();

        // $photos =Photos::factory()->count(1)->for($product)->create();
        // $mainPhoto = $photos->random();

        // $product->mainPhoto = $mainPhoto->id;
        // $product->save();
        // Products::factory(10)->create();
    }

    public function photos_produk(){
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

    public function photos_part(){
        $array = [
            "dummy/part/Part (1).jpg",
            "dummy/part/Part (2).jpg",
            "dummy/part/Part (3).jpg",
            "dummy/part/Part (4).jpg",
            "dummy/part/Part (5).jpg",
            "dummy/part/Part (6).jpg",
            "dummy/part/Part (7).jpg",
            "dummy/part/Part (8).jpg",
            "dummy/part/Part (9).jpg",
            "dummy/part/Part (10).jpg",
            "dummy/part/Part (11).jpg",
            "dummy/part/Part (12).jpg",
            "dummy/part/Part (13).jpg",
            "dummy/part/Part (14).jpg",
            "dummy/part/Part (15).jpg",
            "dummy/part/Part (16).jpg",
            "dummy/part/Part (17).jpg",
            "dummy/part/Part (18).jpg",
            "dummy/part/Part (19).jpg",
            "dummy/part/Part (20).jpg",
            "dummy/part/Part (21).jpg",
            "dummy/part/Part (22).jpg",
            "dummy/part/Part (23).jpg",
            "dummy/part/Part (24).jpg",
            "dummy/part/Part (25).jpg",
            "dummy/part/Part (26).jpg",
            "dummy/part/Part (27).jpg",
        ];

        return($array);
    }
}
