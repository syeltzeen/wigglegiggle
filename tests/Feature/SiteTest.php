<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        foreach (['/', '/care', '/about', '/register', '/thank-you'] as $url) {
            $this->get($url)->assertOk()->assertSee('Wiggle');
        }
    }

    public function test_pages_are_noindex_outside_production(): void
    {
        $this->get('/')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_parent_can_register_interest(): void
    {
        $this->post('/register', $this->validData())
            ->assertRedirect(route('thanks'))
            ->assertSessionHas('enquiry_name', 'Nur Aisyah');

        $this->assertDatabaseHas('enquiries', [
            'parent_name' => 'Nur Aisyah',
            'child_name' => 'Iman',
            'programme' => 'full_day',
            'status' => 'new',
        ]);
    }

    public function test_registration_is_validated(): void
    {
        $this->post('/register', $this->validData([
            'phone' => 'abc',
            'programme' => 'university',
            'child_dob' => now()->addDay()->toDateString(),
        ]))->assertSessionHasErrors(['phone', 'programme', 'child_dob']);

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_honeypot_submissions_are_not_saved(): void
    {
        $this->post('/register', $this->validData(['website' => 'spam.example']))
            ->assertRedirect(route('thanks'));

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_admin_sees_enquiries(): void
    {
        $enquiry = Enquiry::create($this->validData());

        $this->get('/admin/enquiries')->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create())
            ->get('/admin/enquiries')
            ->assertOk()
            ->assertSee('Nur Aisyah');

        $this->actingAs(User::first())
            ->get("/admin/enquiries/{$enquiry->id}")
            ->assertOk()
            ->assertSee('Iman');
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'parent_name' => 'Nur Aisyah',
            'phone' => '012-345 6789',
            'email' => 'aisyah@example.com',
            'child_name' => 'Iman',
            'child_dob' => now()->subYears(4)->toDateString(),
            'programme' => 'full_day',
            'start_term' => 'opening',
            'message' => 'Full day please',
        ], $overrides);
    }
}
