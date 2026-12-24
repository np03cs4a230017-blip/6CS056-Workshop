<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_search_courses(): void
    {
        $response = $this->get('/courses/search?search=Laravel');

        $response->assertRedirect('/login');
    }

    public function test_course_index_page_contains_search_elements_and_csrf_meta(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/courses');

        $response->assertOk();
        $response->assertSee('name="csrf-token"', false);
        $response->assertSee('id="course-search"', false);
        $response->assertSee('id="course-results"', false);
    }

    public function test_normal_user_only_searches_their_own_courses(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);

        $ownCourse = $user->courses()->create([
            'name' => 'Laravel Fundamentals',
            'duration' => 6,
            'fee' => 15000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $user->courses()->create([
            'name' => 'Python Basics',
            'duration' => 4,
            'fee' => 10000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $otherUser->courses()->create([
            'name' => 'Advanced Laravel',
            'duration' => 8,
            'fee' => 25000,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->getJson('/courses/search?search=Laravel');

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment(['id' => $ownCourse->id, 'name' => 'Laravel Fundamentals']);
        $response->assertJsonMissing(['name' => 'Advanced Laravel']);
        $response->assertJsonMissing(['name' => 'Python Basics']);
    }

    public function test_admin_can_search_all_courses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $adminCourse = $admin->courses()->create([
            'name' => 'Laravel API',
            'duration' => 6,
            'fee' => 18000,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $userCourse = $user->courses()->create([
            'name' => 'Laravel Testing',
            'duration' => 4,
            'fee' => 12000,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->getJson('/courses/search?search=Laravel');

        $response->assertOk();
        $response->assertJsonCount(2);
        $response->assertJsonFragment(['id' => $adminCourse->id, 'name' => 'Laravel API']);
        $response->assertJsonFragment(['id' => $userCourse->id, 'name' => 'Laravel Testing']);
    }

    public function test_empty_search_returns_all_accessible_courses_and_missing_returns_empty(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $user->courses()->create([
            'name' => 'Laravel Fundamentals',
            'duration' => 6,
            'fee' => 15000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $user->courses()->create([
            'name' => 'Docker Basics',
            'duration' => 3,
            'fee' => 9000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->getJson('/courses/search?search=')
            ->assertOk()
            ->assertJsonCount(2);

        $this->actingAs($user)
            ->getJson('/courses/search?search=NonExistentCourse')
            ->assertOk()
            ->assertExactJson([]);
    }
}
