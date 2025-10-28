<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\MenuItem;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Burger Spot',
                'slug' => 'burger-spot',
                'city' => 'Amman',
                'description' => 'Juicy burgers',
                'image' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop',
                'items' => [
                    ['name' => 'Classic Burger', 'price' => 3.50, 'image' => null, 'description' => 'Beef, cheese, lettuce'],
                    ['name' => 'Chicken Burger', 'price' => 2.80, 'image' => null, 'description' => 'Crispy chicken']
                ]
            ],
            [
                'name' => 'Pasta Corner',
                'slug' => 'pasta-corner',
                'city' => 'Amman',
                'description' => 'Italian pasta and sauces',
                'image' => 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?q=80&w=1200&auto=format&fit=crop',
                'items' => [
                    ['name' => 'Alfredo', 'price' => 3.20, 'image' => null, 'description' => 'Cream sauce'],
                    ['name' => 'Arrabbiata', 'price' => 2.90, 'image' => null, 'description' => 'Tomato chili']
                ]
            ],
            [
                'name' => 'Pizza House',
                'slug' => 'pizza-house',
                'city' => 'Amman',
                'description' => 'Fresh pizzas',
                'image' => null,
                'items' => [
                    ['name' => 'Margherita', 'price' => 2.50, 'image' => null, 'description' => 'Tomato, mozzarella'],
                    ['name' => 'Pepperoni', 'price' => 3.00, 'image' => null, 'description' => 'Beef pepperoni']
                ]
            ],
            [
                'name' => 'Shawarma King',
                'slug' => 'shawarma-king',
                'city' => 'Amman',
                'description' => 'Shawarma, grills and wraps',
                'image' => null,
                'items' => [
                    ['name' => 'Chicken Shawarma', 'price' => 2.00, 'image' => null, 'description' => 'Garlic, pickles, fries'],
                    ['name' => 'Beef Shawarma', 'price' => 2.50, 'image' => null, 'description' => 'Tahini, pickles']
                ]
            ],
            [
                'name' => 'Sushi World',
                'slug' => 'sushi-world',
                'city' => 'Amman',
                'description' => 'Fresh sushi and Japanese dishes',
                'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=1200&auto=format&fit=crop',
                'items' => [
                    ['name' => 'California Roll', 'price' => 3.50, 'image' => null, 'description' => 'Crab, avocado, cucumber'],
                    ['name' => 'Salmon Nigiri', 'price' => 2.80, 'image' => null, 'description' => 'Fresh salmon']
                ]
            ],
            [
                'name' => 'Sweet Life',
                'slug' => 'sweet-life',
                'city' => 'Amman',
                'description' => 'Delicious cakes and desserts',
                'image' => 'https://images.unsplash.com/photo-1541976076758-347942db1970?q=80&w=1200&auto=format&fit=crop',
                'items' => [
                    ['name' => 'Cheesecake', 'price' => 2.80, 'image' => null, 'description' => 'Creamy'],
                    ['name' => 'Chocolate Mousse', 'price' => 3.10, 'image' => null, 'description' => 'Rich chocolate']
                ]
            ],
        ];

        foreach ($data as $r) {
            $restaurant = Restaurant::firstOrCreate(
                ['slug' => $r['slug']],
                ['name'=>$r['name'],'city'=>$r['city'],'description'=>$r['description'],'image'=>$r['image']]
            );

            foreach ($r['items'] as $it) {
                MenuItem::firstOrCreate(
                    ['restaurant_id'=>$restaurant->id, 'name'=>$it['name']],
                    ['price'=>$it['price'], 'image'=>$it['image'], 'description'=>$it['description']]
                );
            }
        }
    }
}
