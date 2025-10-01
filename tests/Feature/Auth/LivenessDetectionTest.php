<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Services\SimpleFaceApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Mockery;

class LivenessDetectionTest extends TestCase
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

    public function test_liveness_register_screen_can_be_rendered(): void
    {
        $response = $this->get('/liveness/register');

        $response->assertStatus(200);
        $response->assertViewIs('liveness.register');
        $response->assertSee('Liveness Registration');
        $response->assertSee('5-Frame Verification');
    }

    public function test_liveness_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/liveness/login');

        $response->assertStatus(200);
        $response->assertViewIs('liveness.login');
        $response->assertSee('Liveness Login');
    }

    public function test_liveness_test_screen_can_be_rendered(): void
    {
        $response = $this->get('/liveness/test');

        $response->assertStatus(200);
        $response->assertViewIs('liveness.test');
        $response->assertSee('Liveness Test');
    }

    public function test_liveness_instructions_endpoint(): void
    {
        $response = $this->get('/liveness/instructions');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'instructions',
            'actions'
        ]);

        $responseData = $response->json();
        $this->assertContains('blink', $responseData['actions']);
        $this->assertContains('smile', $responseData['actions']);
        $this->assertContains('turn_left', $responseData['actions']);
        $this->assertContains('turn_right', $responseData['actions']);
        $this->assertContains('nod', $responseData['actions']);
    }

    public function test_liveness_registration_requires_all_fields(): void
    {
        $response = $this->post('/liveness/register', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'name',
            'email',
            'password',
            'frames'
        ]);
    }

    public function test_liveness_registration_requires_valid_email(): void
    {
        $response = $this->post('/liveness/register', [
            'name' => 'Test User',
            'email' => 'invalid-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'frames' => []
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_liveness_registration_requires_password_confirmation(): void
    {
        $response = $this->post('/liveness/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different_password',
            'frames' => []
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['password']);
    }

    public function test_liveness_registration_requires_minimum_frames(): void
    {
        $response = $this->post('/liveness/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'frames' => [
                ['action' => 'blink', 'image' => 'data:image/jpeg;base64,test1'],
                ['action' => 'smile', 'image' => 'data:image/jpeg;base64,test2']
            ]
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['frames']);
    }

    public function test_liveness_registration_with_valid_data(): void
    {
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

        $frames = [
            ['action' => 'blink', 'image' => 'data:image/jpeg;base64,' . base64_encode('test1')],
            ['action' => 'smile', 'image' => 'data:image/jpeg;base64,' . base64_encode('test2')],
            ['action' => 'turn_left', 'image' => 'data:image/jpeg;base64,' . base64_encode('test3')],
            ['action' => 'turn_right', 'image' => 'data:image/jpeg;base64,' . base64_encode('test4')],
            ['action' => 'nod', 'image' => 'data:image/jpeg;base64,' . base64_encode('test5')]
        ];

        $response = $this->post('/liveness/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'frames' => $frames
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Liveness registration completed successfully!'
        ]);

        // Verify user was created with liveness data
        $this->assertDatabaseHas('users', [
            'name' => 'Test User',
            'email' => 'test@example.com'
        ]);

        $user = User::where('email', 'test@example.com')->first();
        $this->assertNotNull($user->azure_person_id);
        $this->assertNotNull($user->face_registered_at);

        $azureData = json_decode($user->azure_person_id, true);
        $this->assertEquals('liveness_detection', $azureData['registration_method']);
        $this->assertArrayHasKey('liveness_actions', $azureData);
        $this->assertEquals(5, count($azureData['liveness_actions']));
    }

    public function test_liveness_registration_prevents_duplicate_email(): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        $frames = [
            ['action' => 'blink', 'image' => 'data:image/jpeg;base64,' . base64_encode('test1')],
            ['action' => 'smile', 'image' => 'data:image/jpeg;base64,' . base64_encode('test2')],
            ['action' => 'turn_left', 'image' => 'data:image/jpeg;base64,' . base64_encode('test3')],
            ['action' => 'turn_right', 'image' => 'data:image/jpeg;base64,' . base64_encode('test4')],
            ['action' => 'nod', 'image' => 'data:image/jpeg;base64,' . base64_encode('test5')]
        ];

        $response = $this->post('/liveness/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'frames' => $frames
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_liveness_login_requires_email(): void
    {
        $response = $this->post('/liveness/login', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_liveness_login_with_unregistered_user(): void
    {
        $response = $this->post('/liveness/login', [
            'email' => 'nonexistent@example.com'
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'User not found.'
        ]);
    }

    public function test_liveness_login_with_user_without_liveness_registration(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'azure_person_id' => null
        ]);

        $response = $this->post('/liveness/login', [
            'email' => 'test@example.com'
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'No liveness registration found for this email. Please register with liveness detection first.'
        ]);
    }

    public function test_liveness_login_with_registered_user(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'azure_person_id' => json_encode([
                'primary_face_id' => 'test-face-id',
                'registration_method' => 'liveness_detection',
                'liveness_actions' => ['blink', 'smile', 'turn_left', 'turn_right', 'nod']
            ])
        ]);

        $response = $this->post('/liveness/login', [
            'email' => 'test@example.com'
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'show_camera',
            'message',
            'required_actions'
        ]);

        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertTrue($responseData['show_camera']);
        $this->assertCount(5, $responseData['required_actions']);
    }

    public function test_liveness_login_with_frames_authentication(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'azure_person_id' => json_encode([
                'primary_face_id' => 'test-face-id',
                'registration_method' => 'liveness_detection',
                'liveness_actions' => ['blink', 'smile', 'turn_left', 'turn_right', 'nod']
            ])
        ]);

        // Mock the SimpleFaceApiService for successful verification
        $mockFaceService = $this->createMock(SimpleFaceApiService::class);
        $mockFaceService->method('detectFaces')
            ->willReturn([
                [
                    'faceId' => 'test-face-id',
                    'faceRectangle' => ['top' => 100, 'left' => 100, 'width' => 200, 'height' => 200],
                    'faceAttributes' => ['liveness' => ['score' => 0.95]]
                ]
            ]);

        $mockFaceService->method('verifyFaces')
            ->willReturn(true); // Return boolean for successful verification

        $this->app->instance(SimpleFaceApiService::class, $mockFaceService);

        $frames = [
            ['action' => 'blink', 'image' => 'data:image/jpeg;base64,' . base64_encode('test1')],
            ['action' => 'smile', 'image' => 'data:image/jpeg;base64,' . base64_encode('test2')],
            ['action' => 'turn_left', 'image' => 'data:image/jpeg;base64,' . base64_encode('test3')],
            ['action' => 'turn_right', 'image' => 'data:image/jpeg;base64,' . base64_encode('test4')],
            ['action' => 'nod', 'image' => 'data:image/jpeg;base64,' . base64_encode('test5')]
        ];

        $response = $this->post('/liveness/login', [
            'email' => 'test@example.com',
            'frames' => $frames
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Liveness authentication successful! Logging you in...'
        ]);

        // Verify user is authenticated
        $this->assertAuthenticated();
        $this->assertEquals($user->id, auth()->id());
    }

    public function test_liveness_login_fails_with_insufficient_liveness_score(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'azure_person_id' => json_encode([
                'primary_face_id' => 'test-face-id',
                'registration_method' => 'liveness_detection'
            ])
        ]);

        // Mock the SimpleFaceApiService for low liveness score
        $mockFaceService = $this->createMock(SimpleFaceApiService::class);
        $mockFaceService->method('detectFaces')
            ->willReturn([
                [
                    'faceId' => 'test-face-id',
                    'faceRectangle' => ['top' => 100, 'left' => 100, 'width' => 200, 'height' => 200],
                    'faceAttributes' => ['liveness' => ['score' => 0.3]] // Low liveness score
                ]
            ]);

        $this->app->instance(SimpleFaceApiService::class, $mockFaceService);

        $frames = [
            ['action' => 'blink', 'image' => 'data:image/jpeg;base64,' . base64_encode('test1')]
        ];

        $response = $this->post('/liveness/login', [
            'email' => 'test@example.com',
            'frames' => $frames
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false
        ]);

        // Verify user is not authenticated
        $this->assertGuest();
    }
}
