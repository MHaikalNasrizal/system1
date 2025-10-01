<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Services\SimpleFaceApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Mockery;

class FacialAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_facial_register_screen_can_be_rendered(): void
    {
        $response = $this->get('/facial-register');

        $response->assertStatus(200);
        $response->assertViewIs('facial.register.index');
        $response->assertSee('Facial Registration');
    }

    public function test_facial_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/facial/login');

        $response->assertStatus(200);
        $response->assertViewIs('facial.login.show');
        $response->assertSee('Facial Login');
    }

    public function test_quick_facial_register_screen_can_be_rendered(): void
    {
        $response = $this->get('/facial-register/quick');

        $response->assertStatus(200);
        $response->assertViewIs('facial.register.quick');
        $response->assertSee('Quick Facial Registration');
    }

    public function test_facial_register_management_screen_can_be_rendered(): void
    {
        $response = $this->get('/facial-register/management');

        $response->assertStatus(200);
        $response->assertViewIs('facial.register.management');
        $response->assertSee('Facial Registration Management');
    }

    public function test_facial_register_debug_screen_can_be_rendered(): void
    {
        $response = $this->get('/facial-register/debug');

        $response->assertStatus(200);
        $response->assertViewIs('facial.debug');
        $response->assertSee('Debug Facial Detection');
    }

    public function test_quick_facial_registration_requires_authentication(): void
    {
        $response = $this->post('/facial-register/quick', [
            'face_image' => 'data:image/jpeg;base64,test_image_data'
        ]);

        $response->assertRedirect('/login');
    }

    public function test_facial_login_with_valid_email_shows_camera(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'azure_person_id' => json_encode([
                'primary_face_id' => 'test-face-id',
                'registration_method' => 'facial'
            ])
        ]);

        $response = $this->post('/facial/login', [
            'email' => 'test@example.com'
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'show_camera',
            'message'
        ]);
    }

    public function test_facial_login_with_unregistered_email_fails(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'azure_person_id' => null
        ]);

        $response = $this->post('/facial/login', [
            'email' => 'test@example.com'
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'No face registration found for this email. Please register your face first.'
        ]);
    }

    public function test_facial_login_with_nonexistent_email_fails(): void
    {
        $response = $this->post('/facial/login', [
            'email' => 'nonexistent@example.com'
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'User not found.'
        ]);
    }

    public function test_facial_login_requires_email(): void
    {
        $response = $this->post('/facial/login', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_facial_login_requires_valid_email_format(): void
    {
        $response = $this->post('/facial/login', [
            'email' => 'invalid-email'
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_quick_registration_with_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Mock the SimpleFaceApiService
        $mockFaceService = $this->createMock(SimpleFaceApiService::class);
        $mockFaceService->method('detectFaces')
            ->willReturn([
                [
                    'faceId' => 'test-face-id',
                    'faceRectangle' => ['top' => 100, 'left' => 100, 'width' => 200, 'height' => 200],
                    'faceAttributes' => ['liveness' => ['score' => 0.95]]
                ]
            ]);
        $this->app->instance(SimpleFaceApiService::class, $mockFaceService);

        $response = $this->post('/facial-register/quick', [
            'face_image' => 'data:image/jpeg;base64,' . base64_encode('fake_image_data')
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Face registered successfully!'
        ]);

        // Verify user's face data was updated
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
        ]);

        $user->refresh();
        $this->assertNotNull($user->azure_person_id);
    }

    public function test_quick_registration_requires_face_image(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/facial-register/quick', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['face_image']);
    }

    public function test_facial_statistics_endpoint(): void
    {
        // Create users with different registration states
        User::factory()->create(['azure_person_id' => json_encode(['test' => 'data'])]);
        User::factory()->create(['azure_person_id' => null]);
        User::factory()->create(['azure_person_id' => json_encode(['test' => 'data2'])]);

        $response = $this->get('/facial-register/statistics');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'total_users',
            'registered_faces',
            'unregistered_faces',
            'registration_percentage'
        ]);
    }

    public function test_facial_test_system_endpoint(): void
    {
        $response = $this->get('/facial-register/test');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'azure_connection',
            'database_connection',
            'storage_writable'
        ]);
    }

    public function test_remove_facial_registration_requires_authentication(): void
    {
        $response = $this->delete('/facial-register/remove');

        $response->assertRedirect('/login');
    }

    public function test_remove_facial_registration_for_authenticated_user(): void
    {
        $user = User::factory()->create([
            'azure_person_id' => json_encode(['test' => 'data']),
            'face_image_path' => 'faces/test.jpg'
        ]);
        $this->actingAs($user);

        Storage::disk('public')->put('faces/test.jpg', 'fake_image_data');

        $response = $this->delete('/facial-register/remove');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Face registration removed successfully.'
        ]);

        // Verify user's face data was cleared
        $user->refresh();
        $this->assertNull($user->azure_person_id);
        $this->assertNull($user->face_image_path);
        $this->assertNull($user->face_registered_at);

        // Verify image was deleted
        $this->assertFalse(Storage::disk('public')->exists('faces/test.jpg'));
    }

    public function test_bulk_register_screen_can_be_rendered(): void
    {
        $response = $this->get('/facial-register/bulk');

        $response->assertStatus(200);
        $response->assertViewIs('facial.register.bulk');
        $response->assertSee('Bulk Facial Registration');
    }

    public function test_debug_analyze_requires_face_image(): void
    {
        $response = $this->post('/facial-register/debug/analyze', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['face_image']);
    }
}
