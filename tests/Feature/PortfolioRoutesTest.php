<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioRoutesTest extends TestCase
{
    public function test_portfolio_listing_shows_all_projects_and_live_show_links(): void
    {
        $response = $this->get('/portfolio')->assertStatus(200);
        $response->assertSeeText('Back to Home');
        $response->assertSee(route('home'));

        $projectTitles = [
            'Dashboard Management',
            'Online Store',
            'Startup Landing Page',
            'Bookly — Booking System',
            'FinTrack',
        ];

        foreach (range(1, 5) as $number) {
            $slug = 'porto-' . $number;

            $response->assertSeeText($projectTitles[$number - 1]);
            $response->assertSee(route('portofolio.detail', ['slug' => $slug]));
            $this->get('/portofolio/' . $slug)
                ->assertStatus(200)
                ->assertSeeText('Back')
                ->assertSee(route('home'));
            $this->get('/portfolio/' . $slug)
                ->assertStatus(200)
                ->assertSeeText('Back')
                ->assertSee(route('home'));
        }

        $this->get('/portofolio')->assertStatus(200)->assertSeeText('FinTrack');
    }

    public function test_startup_portfolio_has_header_content_and_footer(): void
    {
        $this->get('/portofolio/porto-3')
            ->assertStatus(200)
            ->assertSeeText('Ubah ide menjadi')
            ->assertSeeText('Strategi yang terarah')
            ->assertSeeText('Dari ide ke hasil')
            ->assertSeeText('Komitmen Nexa')
            ->assertSeeText('Mari bangun sesuatu yang berarti.')
            ->assertSeeText('Seluruh hak cipta dilindungi.')
            ->assertSee(route('home'));
    }
}
