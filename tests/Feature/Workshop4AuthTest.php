<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_success_default_role_password_hashing_and_role_tampering_blocked(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Login')
            ->assertSee('Register')
            ->assertDontSee('Log Out');

        // Validation errors
        $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        // Register while attempting role=admin tampering
        $this->post('/register', [
            'name' => 'Staff One',
            'email' => 'staff1@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'role' => 'admin',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticated();

        $user = User::where('email', 'staff1@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertNotSame('Secret123!', $user->password);
        $this->assertTrue(Hash::check('Secret123!', $user->password));

        // Duplicate email rejected when logged out
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/register', [
            'name' => 'Duplicate',
            'email' => 'staff1@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
        ])->assertSessionHasErrors(['email']);
    }

    public function test_login_invalid_login_session_regeneration_and_logout(): void
    {
        $user = User::create([
            'name' => 'Staff Login',
            'email' => 'login@example.com',
            'password' => 'Password123!',
        ]);

        // Protected routes redirect guests to login
        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/courses/create')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));
        $this->get('/students/create')->assertRedirect(route('login'));

        // Invalid login returns generic error for both wrong password and unknown email
        $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'WrongPassword',
        ])->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);

        $this->post('/login', [
            'email' => 'unknown@example.com',
            'password' => 'WrongPassword',
        ])->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
        $this->assertGuest();

        // Successful login regenerates session ID and redirects to intended URL (/students/create)
        $this->get('/login')->assertOk();
        $sessionIdBeforeLogin = session()->getId();

        $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'Password123!',
        ])->assertRedirect(route('students.create'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionIdBeforeLogin, session()->getId());

        // Authenticated navbar shows Courses, Students, Log Out
        $this->get('/courses')
            ->assertOk()
            ->assertSee('Courses')
            ->assertSee('Students')
            ->assertSee('Log Out');

        // Logout invalidates session and blocks protected pages
        $sessionIdBeforeLogout = session()->getId();
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotSame($sessionIdBeforeLogout, session()->getId());

        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));
    }

    public function test_course_ownership_isolation_shared_students_and_admin_full_access(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));

        // Running seeder twice stays idempotent
        $this->seed(DatabaseSeeder::class);
        $this->assertSame(1, User::where('email', 'admin@example.com')->count());

        $userA = User::create([
            'name' => 'User A',
            'email' => 'usera@example.com',
            'password' => 'Password123!',
        ]);
        $userB = User::create([
            'name' => 'User B',
            'email' => 'userb@example.com',
            'password' => 'Password123!',
        ]);

        // User A creates a course (even with spoofed user_id, owner must be User A)
        $this->actingAs($userA)->post('/courses', [
            'name' => 'User A Course',
            'description' => 'Private to User A',
            'duration' => 10,
            'fee' => 500,
            'difficulty' => 'Easy',
            'is_active' => 1,
            'user_id' => $userB->id,
        ])->assertRedirect(route('courses.index'));

        $courseA = Course::where('name', 'User A Course')->firstOrFail();
        $this->assertSame($userA->id, $courseA->user_id);

        // User A creates a shared Student
        $this->actingAs($userA)->post('/students', [
            'name' => 'Shared Student',
            'email' => 'shared@example.com',
            'phone' => '9800001234',
        ])->assertRedirect(route('students.index'));
        $student = Student::firstOrFail();

        // User B creates their own course
        $courseB = $userB->courses()->create([
            'name' => 'User B Course',
            'description' => 'Private to User B',
            'duration' => 6,
            'fee' => 800,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        // Owner isolation: User B sees only their own course and gets 403 on User A's course
        $this->actingAs($userB)->get('/courses')
            ->assertOk()
            ->assertSee('User B Course')
            ->assertDontSee('User A Course');

        $this->actingAs($userB)->get(route('courses.show', $courseA))->assertForbidden();
        $this->actingAs($userB)->get(route('courses.edit', $courseA))->assertForbidden();
        $this->actingAs($userB)->put(route('courses.update', $courseA), [
            'name' => 'Hacked',
            'duration' => 5,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ])->assertForbidden();
        $this->actingAs($userB)->delete(route('courses.destroy', $courseA))->assertForbidden();

        // Shared students: User B has full access to Students created by User A
        $this->actingAs($userB)->get(route('students.index'))->assertOk();
        $this->actingAs($userB)->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Shared Student']);
        $this->actingAs($userB)->get(route('students.show', $student))->assertOk();
        $this->actingAs($userB)->get(route('students.edit', $student))->assertOk();

        // Admin can see and manage ALL users' courses and students
        $this->actingAs($admin)->get('/courses')
            ->assertOk()
            ->assertSee('User A Course')
            ->assertSee('User B Course');

        $this->actingAs($admin)->get(route('courses.show', $courseA))->assertOk();
        $this->actingAs($admin)->get(route('courses.edit', $courseA))->assertOk();
        $this->actingAs($admin)->put(route('courses.update', $courseA), [
            'name' => 'Admin Updated Course A',
            'description' => 'Updated by admin',
            'duration' => 12,
            'fee' => 750,
            'difficulty' => 'Medium',
            'is_active' => 1,
        ])->assertRedirect(route('courses.show', $courseA));

        $this->assertDatabaseHas('courses', [
            'id' => $courseA->id,
            'name' => 'Admin Updated Course A',
        ]);

        $this->actingAs($admin)->delete(route('courses.destroy', $courseB))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $courseB->id]);
    }
}
