<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeathRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_register_and_search_death_record(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('deaths.store'), [
            'deceased_name' => 'Karim Uddin',
            'dod' => '2025-03-10',
            'gender' => 'Male',
            'age' => 72,
            'cause_of_death' => 'Natural causes',
            'family_contact' => 'Nusrat Karim',
            'next_of_kin' => 'Nusrat Karim',
            'village' => 'South Village',
            'sector' => 'East',
        ]);

        $response->assertRedirect(route('deaths.index'));
        $this->assertDatabaseHas('death_records', [
            'deceased_name' => 'Karim Uddin',
            'registered_by' => $user->id,
            'age' => 72,
        ]);

        $this->get(route('deaths.index', ['search' => 'Karim']))
            ->assertOk()
            ->assertSee('Karim Uddin');
        $this->get(route('deaths.certificate', 1))
            ->assertOk()
            ->assertSee('UNOFFICIAL REGISTER COPY')
            ->assertSee('not a government-issued death certificate');
    }
}
