<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_registration_creates_user_with_correct_password(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'test@example.com')->first();
        
        // Test that the password was hashed correctly
        $this->assertTrue(\Hash::check('password', $user->password));
        
        // Test that we can manually authenticate this user
        $loginResponse = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);
        
        $this->assertAuthenticated();
    }

    public function test_registration_validation_rules(): void
    {
        // Test required fields
        $response = $this->post('/register', []);
        
        $response->assertSessionHasErrors(['name', 'email', 'password']);

        // Test email format
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'invalid-email',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        
        $response->assertSessionHasErrors(['email']);

        // Test password confirmation
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'different',
        ]);
        
        $response->assertSessionHasErrors(['password']);
    }

    public function test_duplicate_email_registration_fails(): void
    {
        // Create a user first
        User::factory()->create([
            'email' => 'test@example.com',
        ]);

        // Try to register with the same email
        $response = $this->post('/register', [
            'name' => 'Test User 2',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors(['email']);
        
        // Verify only one user exists with this email
        $this->assertEquals(1, User::where('email', 'test@example.com')->count());
    }
}