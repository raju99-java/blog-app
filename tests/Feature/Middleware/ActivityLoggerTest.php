<?php

namespace Tests\Feature\Middleware;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ActivityLoggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_logger_writes_log(): void
    {
        Log::spy();
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/dashboard')->assertOk();

        Log::shouldHaveReceived('info')->withArgs(function ($message, $context) use ($user) {
            return $message === 'user.activity' && ($context['user_id'] ?? null) === $user->id;
        });
    }
}
