<?php

namespace Tests\Feature;

use App\Support\NusantaraContent;
use Tests\TestCase;

class PublicFrontendTest extends TestCase
{
    public function test_home_and_static_pages_render_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('NUSANTARA FISHERIES · PROTEIN FROM INDONESIAN WATERS')
            ->assertSee('OFFICIAL COMPANY PROFILE VIDEO')
            ->assertSee('CEO MESSAGE')
            ->assertSee('info@nusantarafisheries.id');

        $this->get('/about')->assertOk()->assertSee('ABOUT NUSANTARA FISHERIES');
        $this->get('/business-line')->assertOk()->assertSee('Six Specialized Business Lines');
        $this->get('/products')->assertOk()->assertSee('Certified Seafood Across Every Segment');
        $this->get('/products?category=canned-tuna')->assertOk()->assertSee('Tuna Royale');
        $this->get('/insight/sustainability')->assertOk()->assertSee('SUSTAINABILITY ACTION');
        $this->get('/insight/recipe')->assertOk()->assertSee('Nusantara Tuna Fried Rice');
        $this->get('/insight/article')->assertOk()->assertSee('Inside the Six Integrated Business Lines');
        $this->get('/partner')->assertOk()->assertSee('Partner Directly with Nusantara Fisheries');
    }

    public function test_all_business_line_product_recipe_and_article_detail_routes_render(): void
    {
        foreach (NusantaraContent::businessLines() as $unit) {
            $this->get('/business-line/'.$unit['slug'])
                ->assertOk()
                ->assertSee($unit['name']);
        }

        foreach (NusantaraContent::products() as $product) {
            $this->get('/products/'.$product['slug'])
                ->assertOk()
                ->assertSee($product['name']);
        }

        foreach (NusantaraContent::recipes() as $recipe) {
            $this->get('/insight/recipe/'.$recipe['slug'])
                ->assertOk()
                ->assertSee($recipe['title']['en']);
        }

        foreach (NusantaraContent::articles() as $article) {
            $this->get('/insight/article/'.$article['slug'])
                ->assertOk()
                ->assertSee($article['title']['en']);
        }
    }

    public function test_invalid_slugs_return_404(): void
    {
        $this->get('/business-line/not-a-unit')->assertNotFound();
        $this->get('/products/not-a-product')->assertNotFound();
        $this->get('/insight/recipe/not-a-recipe')->assertNotFound();
        $this->get('/insight/article/not-an-article')->assertNotFound();
    }

    public function test_locale_switching_persists_in_session_across_pages(): void
    {
        $this->from('/')
            ->post('/locale/id')
            ->assertRedirect('/')
            ->assertSessionHas('locale', 'id');

        $this->withSession(['locale' => 'id'])
            ->get('/')
            ->assertOk()
            ->assertSee('NUSANTARA FISHERIES · PROTEIN PERAIRAN NUSANTARA')
            ->assertSee('PESAN DIREKTUR UTAMA')
            ->assertSee('Jadi Mitra Kami');

        $this->withSession(['locale' => 'id'])
            ->get('/about')
            ->assertOk()
            ->assertSee('TENTANG NUSANTARA FISHERIES');

        $this->from('/about')
            ->post('/locale/en')
            ->assertRedirect('/about')
            ->assertSessionHas('locale', 'en');
    }

    public function test_partner_form_supports_query_prefill_validation_and_submission(): void
    {
        $this->get('/partner?type=horeca&product=Frozen+Tilapia+Fillet')
            ->assertOk()
            ->assertSee('value="horeca" class="sr-only partner-type-radio" checked', false)
            ->assertSee('value="Frozen Tilapia Fillet" selected', false);

        $this->from('/partner')
            ->post('/partner', [])
            ->assertRedirect('/partner')
            ->assertSessionHasErrors(['partner_type', 'name', 'company', 'email', 'country', 'unit', 'volume']);

        $response = $this->post('/partner', [
            'partner_type' => 'overseas-importer',
            'name' => 'Daniel Carter',
            'company' => 'Pacific Seafood Imports LLC',
            'email' => 'daniel@pacificseafood.example',
            'country' => 'United States',
            'unit' => 'Tuna Saku, Steak & Poke',
            'volume' => '1-3 Containers / Quarter',
            'notes' => 'Looking for 40ft container quote.',
        ]);

        $response->assertRedirect('/partner')
            ->assertSessionHas('inquiry_receipt')
            ->assertSessionHas('toast');

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Partnership Inquiry Received')
            ->assertSee('Daniel Carter')
            ->assertSee('Pacific Seafood Imports LLC');
    }
}
