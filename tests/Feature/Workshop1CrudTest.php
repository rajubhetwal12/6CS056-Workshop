<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop1CrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud_flow_and_validation(): void
    {
        $this->get('/students')
            ->assertOk()
            ->assertSee('No students found.');

        $this->get('/students/create')->assertOk();

        // Validation failure
        $this->post('/students', [])
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        // Create student
        $this->post('/students', [
            'name' => 'Aarav Sharma',
            'email' => 'aarav@example.com',
            'phone' => '9800000001',
            'address' => 'Kathmandu',
            'date_of_birth' => '2002-05-14',
        ])->assertRedirect(route('students.index'))
            ->assertSessionHas('success');

        $student = Student::firstOrFail();

        // Duplicate email rejected
        $this->post('/students', [
            'name' => 'Duplicate Student',
            'email' => 'aarav@example.com',
            'phone' => '9800000002',
        ])->assertSessionHasErrors(['email']);

        // List & detail
        $this->get('/students')->assertOk()->assertSee('Aarav Sharma');
        $this->get("/students/{$student->id}")->assertOk()->assertSee('aarav@example.com');
        $this->get('/students/9999')->assertNotFound();

        // Edit & update keeping same email
        $this->get("/students/{$student->id}/edit")->assertOk()->assertSee('Aarav Sharma');
        $this->put("/students/{$student->id}", [
            'name' => 'Aarav Updated',
            'email' => 'aarav@example.com',
            'phone' => '9800000099',
            'address' => 'Lalitpur',
            'date_of_birth' => '2002-05-14',
        ])->assertRedirect("/students/{$student->id}")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Aarav Updated',
            'phone' => '9800000099',
        ]);

        // Delete
        $this->delete("/students/{$student->id}")
            ->assertRedirect('/students')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_course_crud_flow_and_validation(): void
    {
        $this->get('/courses')
            ->assertOk()
            ->assertSee('No courses found.');

        $this->get('/courses/create')->assertOk();

        // Validation failure (including invalid difficulty)
        $this->post('/courses', [
            'difficulty' => 'Impossible',
        ])->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

        // Create course
        $this->post('/courses', [
            'name' => 'Advanced Full Stack',
            'description' => 'Laravel and modern web development',
            'duration' => 12,
            'fee' => 1500.50,
            'difficulty' => 'Medium',
            'is_active' => 1,
        ])->assertRedirect(route('courses.index'))
            ->assertSessionHas('success');

        $course = Course::firstOrFail();

        // List & detail
        $this->get('/courses')->assertOk()->assertSee('Advanced Full Stack');
        $this->get("/courses/{$course->id}")->assertOk()->assertSee('1,500.50');
        $this->get('/courses/9999')->assertNotFound();

        // Edit & update
        $this->get("/courses/{$course->id}/edit")->assertOk();
        $this->put("/courses/{$course->id}", [
            'name' => 'Advanced Full Stack Updated',
            'description' => 'Updated description',
            'duration' => 16,
            'fee' => 2000.00,
            'difficulty' => 'Hard',
            'is_active' => 0,
        ])->assertRedirect("/courses/{$course->id}")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Advanced Full Stack Updated',
            'difficulty' => 'Hard',
            'is_active' => 0,
        ]);

        // Delete
        $this->delete("/courses/{$course->id}")
            ->assertRedirect('/courses')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
