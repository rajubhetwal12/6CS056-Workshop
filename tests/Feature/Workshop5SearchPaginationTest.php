<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Workshop5SearchPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_respects_authorization_and_filters_by_name(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $userA->courses()->create([
            'name' => 'Laravel Fundamentals',
            'description' => 'PHP and Laravel',
            'duration' => 8,
            'fee' => 1000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
        $userA->courses()->create([
            'name' => 'React Frontend',
            'description' => 'SPA',
            'duration' => 6,
            'fee' => 900,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);
        $userB->courses()->create([
            'name' => 'Laravel Advanced Security',
            'description' => 'Gates and Policies',
            'duration' => 10,
            'fee' => 1500,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        // Unauthenticated users cannot access search
        $this->get('/courses/search?search=Laravel')->assertRedirect(route('login'));

        // User A searching "Laravel" sees ONLY their own Laravel course, NOT User B's
        $this->actingAs($userA)
            ->getJson('/courses/search?search=Laravel')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Fundamentals'])
            ->assertJsonMissing(['name' => 'Laravel Advanced Security']);

        // Searching non-existent term returns empty array
        $this->actingAs($userA)
            ->getJson('/courses/search?search=NonExistentXYZ')
            ->assertOk()
            ->assertExactJson([]);

        // Clearing search returns all of User A's own courses
        $this->actingAs($userA)
            ->getJson('/courses/search?search=')
            ->assertOk()
            ->assertJsonCount(2);

        // Admin searching "Laravel" sees courses across ALL users
        $this->actingAs($admin)
            ->getJson('/courses/search?search=Laravel')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['name' => 'Laravel Fundamentals'])
            ->assertJsonFragment(['name' => 'Laravel Advanced Security']);
    }

    public function test_students_index_does_not_query_students_and_data_endpoint_paginates_and_searches(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 25; $i++) {
            Student::create([
                'name' => $i <= 12 ? "John Student {$i}" : "Jane Learner {$i}",
                'email' => "student{$i}@example.com",
                'phone' => sprintf('98000000%02d', $i),
                'address' => 'Kathmandu',
                'date_of_birth' => '2001-01-01',
            ]);
        }

        // Unauthenticated cannot access /students/data
        $this->get('/students/data?page=1')->assertRedirect(route('login'));

        // /students page returns Blade view WITHOUT querying students table
        DB::enableQueryLog();
        DB::flushQueryLog();
        $this->actingAs($user)
            ->get('/students')
            ->assertOk()
            ->assertSee('id="student-search"', false)
            ->assertSee('id="student-table-body"', false)
            ->assertSee('id="student-pagination"', false)
            ->assertDontSee('John Student 1');

        $queries = collect(DB::getQueryLog())->pluck('query')->implode("\n");
        $this->assertStringNotContainsString('students', $queries);
        DB::disableQueryLog();

        // Page 1 returns 10 students, current_page = 1, last_page = 3 (25 / 10 -> 3)
        $this->actingAs($user)
            ->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(10, 'students');

        // Page 2 returns 10 students
        $this->actingAs($user)
            ->getJson('/students/data?page=2')
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(10, 'students');

        // Page 3 returns remaining 5 students
        $this->actingAs($user)
            ->getJson('/students/data?page=3')
            ->assertOk()
            ->assertJsonPath('current_page', 3)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(5, 'students');

        // Searching "John" (12 matches) gives last_page = 2
        $this->actingAs($user)
            ->getJson('/students/data?search=John&page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students');

        $this->actingAs($user)
            ->getJson('/students/data?search=John&page=2')
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(2, 'students');

        // No matches returns empty students array and last_page = 1
        $this->actingAs($user)
            ->getJson('/students/data?search=NoMatchStudent&page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(0, 'students');
    }
}
