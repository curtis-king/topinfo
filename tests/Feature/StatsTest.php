<?php

namespace Tests\Feature;

use App\Http\Controllers\StatsController;
use App\Models\SiteHit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatsTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Linux; Android 14) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0 Mobile Safari/537.36';

    public function test_public_pages_are_counted_with_source_and_device(): void
    {
        $this->withHeaders(['User-Agent' => self::BROWSER, 'Referer' => 'https://www.google.com/'])
            ->get('/sfec')->assertOk();

        $hit = SiteHit::sole();
        $this->assertSame('view', $hit->type);
        $this->assertSame('/sfec', $hit->name);
        $this->assertSame('Google', $hit->source);
        $this->assertSame('mobile', $hit->device);
        $this->assertSame(16, strlen($hit->visitor));
    }

    public function test_bots_and_logged_in_team_members_are_not_counted(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)'])->get('/sfec');
        $this->withHeaders(['User-Agent' => 'WhatsApp/2.23.20'])->get('/sfec');
        $this->withHeaders(['User-Agent' => ''])->get('/sfec');
        $this->actingAs($this->userWithRole())->withHeaders(['User-Agent' => self::BROWSER])->get('/sfec');

        $this->assertDatabaseCount('site_hits', 0);
    }

    public function test_the_same_visitor_counts_as_one_visit_but_several_page_views(): void
    {
        foreach (['/', '/sfec', '/sfec'] as $page) {
            $this->withHeaders(['User-Agent' => self::BROWSER])->get($page);
        }

        $summary = StatsController::summary(7);

        $this->assertSame(1, $summary['visitsToday']);
        $this->assertSame(1, $summary['visits']);
        $this->assertSame(3, $summary['pageViews']);
        $this->assertSame(2, $summary['pages']['Page SFEC']);
    }

    public function test_visitor_actions_are_recorded_and_unknown_actions_refused(): void
    {
        $this->withHeaders(['User-Agent' => self::BROWSER])
            ->post(route('stats.event'), ['name' => 'audit_whatsapp', 'label' => 'Factura'])
            ->assertNoContent();

        $this->withHeaders(['User-Agent' => self::BROWSER])
            ->post(route('stats.event'), ['name' => 'nimporte_quoi'])
            ->assertSessionHasErrors('name');

        $summary = StatsController::summary(7);
        $this->assertSame(1, $summary['events']['audit_whatsapp']);
        $this->assertSame(1, $summary['auditByProduct']['Factura']);
    }

    public function test_statistics_page_is_reserved_to_admins(): void
    {
        // Visite anonyme d'abord (les visites des membres connectés ne sont pas comptées)
        $this->withHeaders(['User-Agent' => self::BROWSER])->get('/sfec');

        $this->get(route('stats.index'))->assertRedirect(route('login'));
        $this->actingAs($this->userWithRole('user'))->get(route('stats.index'))->assertForbidden();

        $this->actingAs($this->userWithRole())
            ->get(route('stats.index', ['jours' => 7]))
            ->assertOk()
            ->assertSee('Statistiques du site')
            ->assertSee('Page SFEC');

        $this->get(route('dashboard'))->assertOk()->assertSee('Visites des 7 derniers jours');
    }
}
