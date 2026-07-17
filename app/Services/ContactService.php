<?php

namespace App\Services;

use App\Handlers\ContactMailHandler;
use App\Models\ContactRequest;
use App\Repositories\ContactRequestRepository;
use Illuminate\Http\Request;

class ContactService
{
    public function __construct(
        private readonly DeepSeekContactAnalysisService $analysisService,
        private readonly ContactRequestRepository $repository,
        private readonly ContactMailHandler $mailHandler,
    ) {}

    public function submit(array $data, Request $request): ContactRequest
    {
        $analysis = $this->analysisService->analyze($data);

        $contactRequest = $this->repository->create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'comment' => $data['comment'],
            'sentiment' => $analysis['sentiment'],
            'category' => $analysis['category'],
            'auto_reply' => $analysis['auto_reply'],
            'ai_available' => $analysis['ai_available'],
            'ai_error' => $analysis['ai_error'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $this->mailHandler->send($contactRequest);

        return $contactRequest;
    }
}
