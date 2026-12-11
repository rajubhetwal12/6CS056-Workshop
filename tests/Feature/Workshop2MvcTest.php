<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class Workshop2MvcTest extends TestCase
{
    use RefreshDatabase;

    public function test_resource_routes_and_student_model_casts_and_accessor(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $student = Student::create([
            'name' => 'Maya Gurung',
            'email' => 'maya@example.com',
            'phone' => '9811111111',
            'address' => 'Pokhara',
            'date_of_birth' => '2000-06-15',
        ]);

        $this->assertInstanceOf(Carbon::class, $student->date_of_birth);
        $this->assertSame($student->date_of_birth->age, $student->age);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('15 Jun 2000')
            ->assertSee((string) $student->age);

        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('2000-06-15');
    }

    public function test_course_casts_and_named_routes(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $course = $user->courses()->create([
            'name' => 'Laravel MVC',
            'description' => 'Separating concerns with MVC',
            'duration' => 8,
            'fee' => 999.5,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ]);

        $this->assertIsBool($course->is_active);
        $this->assertTrue($course->is_active);
        $this->assertSame('999.50', $course->fee);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('999.50')
            ->assertSee('Yes');
    }
}
