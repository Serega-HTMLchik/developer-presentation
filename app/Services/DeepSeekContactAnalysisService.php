<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class DeepSeekContactAnalysisService
{
    public function analyze(array $contact): array
    {
        $fallback = $this->fallbackAnalysis($contact);
        $apiKey = config('contact.deepseek.api_key');

        if (blank($apiKey)) {
            return $fallback + ['ai_available' => false, 'ai_error' => 'DeepSeek API key is not configured.'];
        }

        try {
            $response = Http::timeout((int) config('contact.deepseek.timeout', 12))
                ->withToken($apiKey)
                ->acceptJson()
                ->post(config('contact.deepseek.base_url') . '/chat/completions', [
                    'model' => config('contact.deepseek.model', 'deepseek-v4-flash'),
                    'messages' => $this->messages($contact),
                    'thinking' => ['type' => config('contact.deepseek.thinking') ? 'enabled' : 'disabled'],
                    'reasoning_effort' => config('contact.deepseek.reasoning_effort', 'high'),
                    'stream' => false,
                    'response_format' => ['type' => 'json_object'],
                ]);

            if ($response->failed()) {
                Log::channel('contact_requests')->warning('DeepSeek request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return $fallback + [
                    'ai_available' => false,
                    'ai_error' => 'DeepSeek responded with HTTP ' . $response->status() . '.',
                ];
            }

            $content = data_get($response->json(), 'choices.0.message.content');
            $decoded = is_string($content) ? json_decode($content, true) : null;

            if (!is_array($decoded)) {
                return $fallback + ['ai_available' => false, 'ai_error' => 'DeepSeek returned invalid JSON.'];
            }

            return [
                'sentiment' => $this->normalize($decoded['sentiment'] ?? null, ['positive', 'neutral', 'negative'], 'neutral'),
                'category' => $this->normalize($decoded['category'] ?? null, ['website', 'app', 'support', 'pricing', 'partnership', 'other'], 'other'),
                'auto_reply' => trim((string) ($decoded['auto_reply'] ?? $fallback['auto_reply'])),
                'ai_available' => true,
                'ai_error' => null,
            ];
        } catch (Throwable $exception) {
            Log::channel('contact_requests')->warning('DeepSeek request exception', [
                'message' => $exception->getMessage(),
            ]);

            return $fallback + ['ai_available' => false, 'ai_error' => $exception->getMessage()];
        }
    }

    private function messages(array $contact): array
    {
        return [
            [
                'role' => 'system',
                'content' => 'Analyze a Russian contact form request. Return only valid JSON with keys: sentiment (positive|neutral|negative), category (website|app|support|pricing|partnership|other), auto_reply (polite Russian reply to the user, 2-4 sentences).',
            ],
            [
                'role' => 'user',
                'content' => json_encode([
                    'name' => $contact['name'],
                    'phone' => $contact['phone'],
                    'email' => $contact['email'],
                    'comment' => $contact['comment'],
                ], JSON_UNESCAPED_UNICODE),
            ],
        ];
    }

    private function fallbackAnalysis(array $contact): array
    {
        return [
            'sentiment' => 'neutral',
            'category' => 'other',
            'auto_reply' => sprintf(
                '%s, спасибо за обращение. Я получил сообщение и свяжусь с вами после изучения деталей.',
                $contact['name']
            ),
        ];
    }

    private function normalize(?string $value, array $allowed, string $default): string
    {
        $value = strtolower(trim((string) $value));

        return in_array($value, $allowed, true) ? $value : $default;
    }
}
