<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Mail;
use App\Models\Otp;

class OtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_otp_creates_record_and_returns_success()
    {
        Mail::fake();

        $response = $this->postJson(route('register.send-otp'), [
            'email' => 'testuser@example.com',
            'name' => 'Test User',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['success']);

        $this->assertDatabaseHas('otps', [
            'email' => 'testuser@example.com',
        ]);
    }
}
