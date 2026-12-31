<?php

namespace Tests\Feature;

use App\Support\Products;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_four_products_with_demo_links(): void
    {
        $html = $this->get('/produk')
            ->assertOk()
            ->assertSee('<title>Produk: Aplikasi Siap Pakai | ASD Production</title>', false)
            ->assertSeeInOrder(['Buku Ngaji Digital', 'TPQ Monitor', 'BelajarYuk!! Akademik', 'Toko Online', 'Belum ada yang cocok?'])
            ->getContent();

        foreach (Products::all() as $product) {
            $this->assertStringContainsString('href="'.$product['demo_url'].'"', $html);
            $this->assertStringContainsString('id="'.$product['slug'].'"', $html);
            $this->assertFileExists(public_path($product['image']));
        }
    }

    public function test_system_erp_is_not_offered_as_a_product(): void
    {
        $this->get('/produk')->assertOk()->assertDontSee('System ERP')->assertDontSee('Nexora');
    }

    public function test_home_and_belajar_yuk_link_to_products(): void
    {
        $this->get('/')->assertSee('href="'.route('products.index').'"', false)->assertSee('Lihat produk');
        $this->get('/belajar-yuk')->assertSee('href="'.route('products.index').'#buku-ngaji-digital"', false);
    }
}
