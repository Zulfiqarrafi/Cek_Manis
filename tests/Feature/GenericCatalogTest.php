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

    public function test_all_45_products_have_accurate_sugar_math_and_valid_levels(): void
    {
        $products = ProductService::all();

        $this->assertCount(45, $products);

        foreach ($products as $id => $product) {
            $expectedTeaspoons = round($product['sugar'] / 4.2, 1);
            $expectedLevel = $product['sugar'] > 15
                ? 'TINGGI'
                : ($product['sugar'] > 5 ? 'SEDANG' : 'RENDAH');

            $this->assertEqualsWithDelta(
                $expectedTeaspoons,
                $product['sugar_teaspoons'],
                0.05,
                "Product #{$id} ({$product['name']}) sugar_teaspoons mismatch."
            );
            $this->assertSame(
                $expectedLevel,
                $product['sugar_level'],
                "Product #{$id} ({$product['name']}) sugar_level mismatch."
            );
            $this->assertNotSame('fa-mint', $product['icon']);
        }
    }

    public function test_calculator_and_history_calculations_and_workflows(): void
    {
        // Save half-portion teaspoon calculation: 2 sdt * 4.2 * 0.5 = 4.2g (RENDAH)
        $response = $this->post(route('calculator.save'), [
            'name' => 'Teh Hangat',
            'sugar_amount' => 2,
            'unit' => 'teaspoon',
            'portions' => 0.5,
        ]);

        $response->assertRedirect(route('history'));
        $histories = session('histories');
        $this->assertCount(1, $histories);
        $this->assertSame('Teh Hangat (0.5 porsi)', $histories[0]['name']);
        $this->assertSame(4.2, $histories[0]['sugar']);
        $this->assertSame('RENDAH', $histories[0]['level']);

        // Quick-add 5.5g must be classified as SEDANG (consistent with JS <= 5 = RENDAH)
        $this->post(route('history.quick_add'), [
            'name' => 'Camilan Ringan',
            'sugar' => 5.5,
        ])->assertRedirect(route('history'));

        $histories = session('histories');
        $this->assertSame('SEDANG', $histories[0]['level']);

        // Add catalog product #1 (22g TINGGI)
        $this->post(route('catalog.add', ['id' => 1]))->assertRedirect(route('history'));
        $histories = session('histories');
        $this->assertCount(3, $histories);
        $this->assertSame(22, $histories[0]['sugar']);

        // Verify History & Recommendation pages render consistent totals (4.2 + 5.5 + 22 = 31.7g -> WASPADA)
        $this->get(route('history'))
            ->assertOk()
            ->assertSee('31.7g')
            ->assertSee('18.3g');

        $this->get(route('recommendation'))
            ->assertOk()
            ->assertSee('31.7 gram')
            ->assertSee('Waspada');

        // Delete one item and clear history
        $itemId = $histories[0]['id'];
        $this->post(route('history.delete', ['id' => $itemId]))->assertRedirect(route('history'));
        $this->assertCount(2, session('histories'));

        $this->post(route('history.clear'))->assertRedirect(route('history'));
        $this->assertCount(0, session('histories'));

        // Seed demo restores 3 generic items
        $this->post(route('history.seed'))->assertRedirect(route('history'));
        $this->assertCount(3, session('histories'));
    }
}
