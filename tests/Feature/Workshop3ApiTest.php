<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop3ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_rest_api_crud_and_validation(): void
    {
        // Empty list
        $this->getJson('/api/students')
            ->assertOk()
            ->assertExactJson(['data' => []]);

        // Validation failure (422)
        $this->postJson('/api/students', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        // Store (201)
        $createResponse = $this->postJson('/api/students', [
            'name' => 'Sita Thapa',
            'email' => 'sita@example.com',
            'phone' => '9841000001',
            'address' => 'Bhaktapur',
            'date_of_birth' => '2001-03-20',
        ])->assertStatus(201)
            ->assertJsonPath('data.name', 'Sita Thapa')
            ->assertJsonPath('data.email', 'sita@example.com')
            ->assertJsonPath('data.date_of_birth', '2001-03-20')
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'phone', 'address', 'date_of_birth', 'age'],
            ]);

        $studentId = $createResponse->json('data.id');

        // Duplicate email rejected (422)
        $this->postJson('/api/students', [
            'name' => 'Another Sita',
            'email' => 'sita@example.com',
            'phone' => '9841000002',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        // Index (200)
        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // Show (200) & Missing (404)
        $this->getJson("/api/students/{$studentId}")
            ->assertOk()
            ->assertJsonPath('data.id', $studentId);
        $this->getJson('/api/students/9999')->assertNotFound();

        // Update keeping same email (200)
        $this->putJson("/api/students/{$studentId}", [
            'name' => 'Sita Thapa Updated',
            'email' => 'sita@example.com',
            'phone' => '9841000099',
            'address' => 'Kathmandu',
            'date_of_birth' => '2001-03-20',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Sita Thapa Updated')
            ->assertJsonPath('data.phone', '9841000099');

        // Delete (204)
        $this->deleteJson("/api/students/{$studentId}")
            ->assertNoContent();

        $this->getJson("/api/students/{$studentId}")->assertNotFound();
    }

    public function test_courses_rest_api_crud_and_validation(): void
    {
        // Empty list
        $this->getJson('/api/courses')
            ->assertOk()
            ->assertExactJson(['data' => []]);

        // Validation failure (422)
        $this->postJson('/api/courses', [
            'difficulty' => 'Invalid',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);

        // Store (201)
        $createResponse = $this->postJson('/api/courses', [
            'name' => 'REST API Design',
            'description' => 'Building RESTful APIs with Laravel',
            'duration' => 6,
            'fee' => 1200.00,
            'difficulty' => 'Medium',
            'is_active' => true,
        ])->assertStatus(201)
            ->assertJsonPath('data.name', 'REST API Design')
            ->assertJsonPath('data.difficulty', 'Medium')
            ->assertJsonPath('data.is_active', true)
            ->assertJsonStructure([
                'data' => ['id', 'name', 'description', 'duration', 'fee', 'difficulty', 'is_active'],
            ]);

        $courseId = $createResponse->json('data.id');

        // Index (200)
        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // Show (200) & Missing (404)
        $this->getJson("/api/courses/{$courseId}")
            ->assertOk()
            ->assertJsonPath('data.id', $courseId);
        $this->getJson('/api/courses/9999')->assertNotFound();

        // Update (200)
        $this->putJson("/api/courses/{$courseId}", [
            'name' => 'REST API Design Pro',
            'description' => 'Updated course',
            'duration' => 10,
            'fee' => 1800.50,
            'difficulty' => 'Hard',
            'is_active' => false,
        ])->assertOk()
            ->assertJsonPath('data.name', 'REST API Design Pro')
            ->assertJsonPath('data.difficulty', 'Hard')
            ->assertJsonPath('data.is_active', false);

        // Delete (204)
        $this->deleteJson("/api/courses/{$courseId}")
            ->assertNoContent();

        $this->getJson("/api/courses/{$courseId}")->assertNotFound();
    }
}
