<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BirthRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_register_and_print_birth_record(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('births.store'), [
            'child_name' => 'Amina Akter',
            'name_bengali' => 'আমিনা আক্তার',
            'dob' => '2024-01-02',
            'gender' => 'Female',
            'mother_name' => 'Fatema Begum',
            'mother_nationality' => 'Bangladeshi',
            'father_name' => 'Rahim Uddin',
            'father_nationality' => 'Bangladeshi',
            'village' => 'North Village',
            'sector' => 'Central',
            'division_code' => '1',
            'district_code' => '12',
            'upazila_code' => '125',
            'union_code' => '35',
            'registration_office' => 'Village Office',
        ]);

        $response->assertRedirect(route('births.index'));
        $this->assertDatabaseHas('birth_records', [
            'child_name' => 'Amina Akter',
            'birth_reg_no' => '20241121250035001',
            'serial_no' => 1,
            'registered_by' => $user->id,
        ]);

        $this->get(route('births.index'))->assertOk()->assertSee('Amina Akter');
        $this->get(route('births.certificate', 1))
            ->assertOk()
            ->assertSee('UNOFFICIAL REGISTER COPY')
            ->assertSee('not a government-issued birth certificate');
    }

    public function test_birth_date_in_the_future_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('births.create'))
            ->post(route('births.store'), [
                'child_name' => 'Future Child',
                'dob' => now()->addDay()->toDateString(),
                'gender' => 'Male',
                'mother_name' => 'Mother',
                'mother_nationality' => 'Bangladeshi',
                'father_name' => 'Father',
                'father_nationality' => 'Bangladeshi',
                'village' => 'Village',
                'sector' => 'Sector',
                'division_code' => '1',
                'district_code' => '1',
                'upazila_code' => '1',
                'union_code' => '1',
                'registration_office' => 'Office',
            ])
            ->assertSessionHasErrors('dob');

        $this->assertDatabaseCount('birth_records', 0);
    }
}
