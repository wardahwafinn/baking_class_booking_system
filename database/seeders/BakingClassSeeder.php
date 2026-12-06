<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BakingClass;

class BakingClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // [name, category, description, price (placeholder), is_new]
        $classes = [
            ['Taroo-fic Pandan Cake', 'Cake', 'Bake and assemble a layered pandan cake with taro filling.', 220, true],
            ['Earl Grey Dark Chocolate Cake', 'Cake', 'Earl grey sponge paired with dark chocolate cream.', 230, false],
            ['Mango Lychee Fresh Cream Cake', 'Cake', 'Light sponge with fresh cream, mango and lychee.', 220, false],
            ['Black Forest Beauty', 'Cake', 'A classic black forest cake with cherries and chocolate.', 230, false],
            ['Ondeh Ondeh Cake', 'Cake', 'Pandan and gula melaka cake inspired by the local kuih.', 220, false],
            ['Signature Tea Cookie Box', 'Cookies', 'A gift box of assorted tea-flavoured cookies.', 180, false],
            ['New York Cookie', 'Cookies', 'Thick, chunky New York style cookies.', 160, false],
            ['Fleur Cookie Box', 'Cookies', 'Floral-decorated butter cookies in a gift box.', 190, true],
            ['Focaccia Bread', 'Bread', 'Make focaccia dough and decorate it with toppings.', 170, true],
            ['Seasalt Shiopan', 'Bread', 'Japanese salted butter rolls from scratch.', 170, false],
            ['Paris Brest Quartet', 'Pastry', 'Four flavours of choux ring with praline cream.', 250, true],
            ['Choux au Craquelin', 'Pastry', 'Crunchy-topped choux puffs with cream filling.', 210, false],
            ['Fatcarons 1.0', 'Pastry', 'Korean-style macarons with generous fillings.', 220, false],
            ['Buttercream Flower Piping Cake', 'Decoration', 'Pipe buttercream flowers and decorate a cake.', 240, false],
        ];

        foreach ($classes as [$name, $category, $description, $price, $isNew]) {
            BakingClass::create([
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'price' => $price,
                'is_new' => $isNew,
            ]);
        }
}
}
