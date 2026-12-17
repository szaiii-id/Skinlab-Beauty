<?php

namespace Tests\Feature\Domain;

use App\Models\FcmToken;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FcmServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * FcmService with the Google-auth seam stubbed, so tests exercise
     * the real send/cleanup logic against Http::fake() only — never
     * the live Google endpoints.
     */
    private function fakeService(?string $accessToken = 'fake-access-token', ?string $projectId = 'fake-project'): FcmService
    {
        return new class($accessToken, $projectId) extends FcmService
        {
            public function __construct(
                private readonly ?string $token,
                private readonly ?string $project,
            ) {}

            protected function getAccessToken()
            {
                return $this->token;
            }

            protected function getProjectId()
            {
                return $this->project;
            }
        };
    }

    private function tokenFor(User $user, string $token): FcmToken
    {
        return FcmToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'device_type' => 'web',
        ]);
    }

    public function test_no_tokens_sends_nothing(): void
    {
        Http::fake();

        $this->fakeService()->sendToUser(999999, 'Title', 'Body');

        Http::assertNothingSent();
    }

    public function test_missing_credentials_sends_nothing(): void
    {
        config(['services.firebase.credentials' => '']);
        $user = User::factory()->create();
        $this->tokenFor($user, 'device-token-1');
        Http::fake();

        app(FcmService::class)->sendToUser($user->id, 'Title', 'Body');

        Http::assertNothingSent();
    }

    public function test_missing_project_id_sends_nothing(): void
    {
        $user = User::factory()->create();
        $this->tokenFor($user, 'device-token-1');
        Http::fake();

        $this->fakeService('fake-access-token', null)
            ->sendToUser($user->id, 'Title', 'Body');

        Http::assertNothingSent();
    }

    public function test_sends_notification_to_every_device_token(): void
    {
        $user = User::factory()->create();
        $this->tokenFor($user, 'device-token-1');
        $this->tokenFor($user, 'device-token-2');
        Http::fake([
            'fcm.googleapis.com/*' => Http::response(['name' => 'projects/fake-project/messages/ok'], 200),
        ]);

        $this->fakeService()->sendToUser($user->id, 'Order shipped', 'Your parcel is on the way', '/orders');

        Http::assertSentCount(2);
        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'projects/fake-project/messages:send')
                && $request->header('Authorization')[0] === 'Bearer fake-access-token'
                && $request['message']['token'] === 'device-token-1'
                && $request['message']['notification']['title'] === 'Order shipped'
                && $request['message']['notification']['body'] === 'Your parcel is on the way'
                && $request['message']['webpush']['fcm_options']['link'] === url('/orders');
        });
        Http::assertSent(fn ($request) => $request['message']['token'] === 'device-token-2');

        // Successful sends keep the tokens registered.
        $this->assertSame(2, FcmToken::where('user_id', $user->id)->count());
    }

    public function test_unregistered_token_is_deleted_others_kept(): void
    {
        $user = User::factory()->create();
        $dead = $this->tokenFor($user, 'dead-token');
        $alive = $this->tokenFor($user, 'alive-token');
        Http::fake(function ($request) {
            if (($request['message']['token'] ?? null) === 'dead-token') {
                return Http::response([
                    'error' => [
                        'details' => [['errorCode' => 'UNREGISTERED']],
                        'status' => 'NOT_FOUND',
                    ],
                ], 404);
            }

            return Http::response(['name' => 'projects/fake-project/messages/ok'], 200);
        });

        $this->fakeService()->sendToUser($user->id, 'Title', 'Body');

        $this->assertDatabaseMissing('fcm_tokens', ['id' => $dead->id]);
        $this->assertDatabaseHas('fcm_tokens', ['id' => $alive->id]);
    }

    public function test_other_failures_keep_the_token(): void
    {
        $user = User::factory()->create();
        $token = $this->tokenFor($user, 'device-token-1');
        Http::fake([
            'fcm.googleapis.com/*' => Http::response(['error' => ['details' => [['errorCode' => 'INTERNAL']]]], 500),
        ]);

        $this->fakeService()->sendToUser($user->id, 'Title', 'Body');

        $this->assertDatabaseHas('fcm_tokens', ['id' => $token->id]);
    }

    public function test_connection_exception_is_swallowed_and_token_kept(): void
    {
        $user = User::factory()->create();
        $token = $this->tokenFor($user, 'device-token-1');
        Http::fake(function () {
            throw new ConnectionException('network down');
        });

        // Must not throw.
        $this->fakeService()->sendToUser($user->id, 'Title', 'Body');

        $this->assertDatabaseHas('fcm_tokens', ['id' => $token->id]);
    }
}
