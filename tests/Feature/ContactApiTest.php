<?php

namespace Tests\Feature;

use App\Mail\OwnerContactNotification;
use App\Mail\UserContactCopy;
use App\Models\ContactRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_request_is_stored_and_notifications_are_sent(): void
    {
        Mail::fake();
        config([
            'contact.owner_email' => 'owner@example.com',
            'contact.deepseek.api_key' => null,
        ]);

        $response = $this->postJson('/api/contact', $this->payload());

        $response
            ->assertCreated()
            ->assertJsonPath('data.sentiment', 'neutral')
            ->assertJsonPath('data.category', 'other')
            ->assertJsonPath('data.ai_available', false);

        $this->assertDatabaseHas('contact_requests', [
            'name' => 'Сергей',
            'phone' => '+7 999 123 45 67',
            'email' => 'client@example.com',
            'sentiment' => 'neutral',
            'category' => 'other',
            'ai_available' => false,
        ]);

        Mail::assertSent(OwnerContactNotification::class, fn ($mail) => $mail->hasTo('owner@example.com'));
        Mail::assertSent(UserContactCopy::class, fn ($mail) => $mail->hasTo('client@example.com'));
    }

    public function test_contact_request_validation_errors_are_returned_as_json(): void
    {
        $response = $this->postJson('/api/contact', [
            'name' => 'S',
            'phone' => 'abc',
            'email' => 'invalid',
            'comment' => 'short',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'email', 'comment']);
    }

    public function test_metrics_endpoint_returns_contact_statistics(): void
    {
        ContactRequest::query()->create($this->contactRecord([
            'category' => 'website',
            'sentiment' => 'positive',
            'ai_available' => true,
        ]));

        ContactRequest::query()->create($this->contactRecord([
            'email' => 'second@example.com',
            'category' => 'support',
            'sentiment' => 'neutral',
            'ai_available' => false,
        ]));

        $response = $this->getJson('/api/metrics');

        $response
            ->assertOk()
            ->assertJsonPath('data.total', 2)
            ->assertJsonPath('data.today', 2)
            ->assertJsonPath('data.ai_unavailable', 1)
            ->assertJsonPath('data.by_category.website', 1)
            ->assertJsonPath('data.by_sentiment.positive', 1);
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Сергей',
            'phone' => '+7 999 123 45 67',
            'email' => 'client@example.com',
            'comment' => 'Нужен сайт-портфолио с формой обратной связи и базовой аналитикой.',
        ], $overrides);
    }

    private function contactRecord(array $overrides = []): array
    {
        return array_replace($this->payload(), [
            'sentiment' => 'neutral',
            'category' => 'other',
            'auto_reply' => 'Спасибо за обращение.',
            'ai_available' => false,
        ], $overrides);
    }
}
