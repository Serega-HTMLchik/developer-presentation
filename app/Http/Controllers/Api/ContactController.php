<?php

namespace App\Http\Controllers\Api;

use App\Handlers\ContactRateLimitHandler;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Throwable;

class ContactController extends Controller
{
    public function __invoke(
        StoreContactRequest $formRequest,
        ContactRateLimitHandler $rateLimit,
        ContactService $service,
    ): JsonResponse {
        $rateLimit->ensureAllowed($formRequest);

        try {
            $contactRequest = $service->submit($formRequest->validated(), $formRequest);

            return response()->json([
                'message' => 'Обращение принято.',
                'data' => [
                    'id' => $contactRequest->id,
                    'sentiment' => $contactRequest->sentiment,
                    'category' => $contactRequest->category,
                    'auto_reply' => $contactRequest->auto_reply,
                    'ai_available' => $contactRequest->ai_available,
                ],
            ], 201);
        } catch (TransportExceptionInterface $exception) {
            Log::channel('contact_requests')->error('Contact email delivery failed', [
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Обращение сохранено, но email-уведомление не отправлено.',
            ], 502);
        } catch (Throwable $exception) {
            Log::channel('contact_requests')->error('Contact request failed', [
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Не удалось обработать обращение.',
            ], 500);
        }
    }
}
