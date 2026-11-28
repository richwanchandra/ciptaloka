<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogCategoryFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_slugs_select_the_matching_catalog_filter(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach ([
            'kaos-jaket' => 'kaos',
            'mug-botol' => 'mug',
            'home-decor' => 'decor',
        ] as $categorySlug => $filterKey) {
            $this->get(route('catalog', ['category' => $categorySlug]))
                ->assertOk()
                ->assertSee("selectedTab: '{$filterKey}'", false);
        }
    }
}
