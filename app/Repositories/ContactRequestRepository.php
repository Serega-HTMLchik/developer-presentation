<?php

namespace App\Repositories;

use App\Models\ContactRequest;
use Illuminate\Support\Carbon;

class ContactRequestRepository
{
    public function create(array $data): ContactRequest
    {
        return ContactRequest::query()->create($data);
    }

    public function metrics(): array
    {
        $today = Carbon::today();

        return [
            'total' => ContactRequest::query()->count(),
            'today' => ContactRequest::query()->where('created_at', '>=', $today)->count(),
            'ai_unavailable' => ContactRequest::query()->where('ai_available', false)->count(),
            'by_category' => $this->groupedCount('category'),
            'by_sentiment' => $this->groupedCount('sentiment'),
            'latest' => ContactRequest::query()
                ->latest()
                ->limit(10)
                ->get(['id', 'name', 'email', 'category', 'sentiment', 'ai_available', 'created_at']),
        ];
    }

    private function groupedCount(string $column): array
    {
        return ContactRequest::query()
            ->selectRaw($column.' as name, count(*) as total')
            ->groupBy($column)
            ->orderByDesc('total')
            ->pluck('total', 'name')
            ->all();
    }
}
