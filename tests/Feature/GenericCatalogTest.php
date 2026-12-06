<?php

namespace Tests\Feature;

use App\Services\ProductService;
use Tests\TestCase;

class GenericCatalogTest extends TestCase
{
    public function test_all_main_pages_render_without_trademarked_brands(): void
    {
        $forbiddenBrands = [
            'Sosro',
            'Mayora',
            'Coca-Cola',
            'Ultrajaya',
            'Ultra Milk',
            'Milo',
            'Oreo',
            'Yakult',
            'Cimory',
            'Frisian Flag',
            'Floridina',
            'Buavita',
            'Minute Maid',
            'Hydro Coco',
            'Sprite',
            'Fanta',
            'Kratingdaeng',
            'Pocari Sweat',
            'Mizone',
            'You C1000',
            'Aqua',
            'Le Minerale',
            'Pristine',
            'Pocky',
            'Beng-Beng',
            'SilverQueen',
            'Chitato',
            'Taro Net',
            'Nescafe',
            'Kopiko',
            'Kopi Kenangan',
            'Good Day',
            'Frestea',
            'Teh Pucuk',
            'Bear Brand',
        ];

        $urls = [
            route('home'),
            route('catalog'),
            route('calculator'),
            route('history'),
            route('recommendation'),
            route('product.detail', ['id' => 1]),
            route('upload'),
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertOk();

            foreach ($forbiddenBrands as $brand) {
                $response->assertDontSee($brand, false);
            }
        }
    }

    public function test_catalog_contains_all_generic_products(): void
    {
        $products = ProductService::all();

        $this->assertCount(45, $products);
        $this->assertSame('Teh Melati Kotak', $products[1]['name']);
        $this->assertSame('Biskuit Sandwich Cokelat Krim Vanila', $products[38]['name']);
    }
}
