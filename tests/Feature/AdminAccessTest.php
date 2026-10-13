<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN_PAGES = [
        '/dashboard',
        '/projects',
        '/services',
        '/partenaires',
        '/actuality',
        '/galerie',
        '/videos',
        '/clients-sfec',
    ];

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (self::ADMIN_PAGES as $page) {
            $this->get($page)->assertRedirect(route('login'));
        }
    }

    public function test_users_without_admin_role_are_forbidden(): void
    {
        $user = $this->userWithRole('user');

        foreach (self::ADMIN_PAGES as $page) {
            $this->actingAs($user)->get($page)->assertForbidden();
        }
    }

    public function test_admins_and_super_admins_can_access_the_back_office(): void
    {
        foreach (['admin', 'super-admin'] as $role) {
            $user = $this->userWithRole($role);

            foreach (self::ADMIN_PAGES as $page) {
                $this->actingAs($user)->get($page)->assertOk();
            }
        }
    }

    public function test_svg_uploads_are_refused(): void
    {
        $this->actingAs($this->userWithRole())
            ->post(route('galerie.store'), [
                'title' => 'SVG',
                'cover_image' => \Illuminate\Http\UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors('cover_image');
    }
}
