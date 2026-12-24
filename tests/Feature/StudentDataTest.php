<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_fetch_student_data(): void
    {
        $response = $this->get('/students/data?page=1');

        $response->assertRedirect('/login');
    }

    public function test_student_index_returns_view_without_student_rows(): void
    {
        $user = User::factory()->create();

        Student::create([
            'name' => 'Hidden Initial Student',
            'email' => 'hidden@example.com',
            'phone' => '9800000000',
        ]);

        $response = $this->actingAs($user)->get('/students');

        $response->assertOk();
        $response->assertDontSee('Hidden Initial Student');
        $response->assertSee('id="student-search"', false);
        $response->assertSee('id="student-table-body"', false);
        $response->assertSee('id="student-pagination"', false);
        $response->assertSee('id="student-previous"', false);
        $response->assertSee('id="student-next"', false);
        $response->assertSee('id="student-page"', false);
    }

    public function test_student_data_endpoint_paginates_ten_per_page(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 25; $i++) {
            Student::create([
                'name' => "Student {$i}",
                'email' => "student{$i}@example.com",
                'phone' => '98000000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        $page1 = $this->actingAs($user)->getJson('/students/data?page=1');
        $page1->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(10, 'students');

        $page2 = $this->actingAs($user)->getJson('/students/data?page=2');
        $page2->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(10, 'students');

        $page3 = $this->actingAs($user)->getJson('/students/data?page=3');
        $page3->assertOk()
            ->assertJsonPath('current_page', 3)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(5, 'students');
    }

    public function test_student_data_endpoint_filters_and_handles_empty_results(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 12; $i++) {
            Student::create([
                'name' => "John Doe {$i}",
                'email' => "john{$i}@example.com",
                'phone' => '98111111' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        Student::create([
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'phone' => '9822222222',
        ]);

        $this->actingAs($user)
            ->getJson('/students/data?search=John&page=2')
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(2, 'students');

        $this->actingAs($user)
            ->getJson('/students/data?search=NoSuchStudent&page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(0, 'students');
    }
}
