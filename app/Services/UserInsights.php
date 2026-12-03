<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;

class UserInsights
{
    /**
     * Answer a question about the users in the database.
     *
     * Days 19-20: works WITHOUT any AI key first. The offline demo mode
     * answers count questions from the live database. If a GEMINI_API_KEY
     * is set in the environment, the real AI provider is tried first and
     * the offline answer is used as a fallback if that call fails.
     *
     * @return array{answer: string, mode: string}
     */
    public function ask(string $question): array
    {
        $offline = $this->answerOffline($question);

        if ($this->hasProviderKey()) {
            $aiAnswer = $this->askProvider($question, $offline);
            if ($aiAnswer !== null) {
                return ['answer' => $aiAnswer, 'mode' => 'gemini'];
            }
        }

        return ['answer' => $offline, 'mode' => 'offline-demo'];
    }

    public function hasProviderKey(): bool
    {
        return (bool) config('services.gemini.key');
    }

    /**
     * Rule-based answers from the live database — no key, no network.
     */
    public function answerOffline(string $question): string
    {
        $q = strtolower($question);
        $total = User::count();
        $active = User::where('status', 'active')->count();
        $inactive = User::where('status', 'inactive')->count();
        $admins = User::where('role', 'admin')->count();
        $thisMonth = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $monthName = now()->format('F Y');

        if (str_contains($q, 'admin')) {
            return $admins === 1
                ? "There is 1 admin out of {$total} users."
                : "There are {$admins} admins out of {$total} users.";
        }
        if (str_contains($q, 'inactive')) {
            return $inactive === 1
                ? "There is 1 inactive user out of {$total} total users."
                : "There are {$inactive} inactive users out of {$total} total users.";
        }
        if (str_contains($q, 'active')) {
            return $active === 1
                ? "There is 1 active user out of {$total} total users."
                : "There are {$active} active users out of {$total} total users.";
        }
        // Newest/oldest first: "newest" contains "new", so it must be
        // checked before the new-users-this-month rule below.
        if (str_contains($q, 'newest') || str_contains($q, 'latest')) {
            $newest = User::orderByDesc('created_at')->first();
            return $newest
                ? "The newest user is {$newest->name} ({$newest->email}), created on {$newest->created_at->format('Y-m-d')}."
                : 'There are no users yet.';
        }
        if (str_contains($q, 'oldest') || str_contains($q, 'first')) {
            $oldest = User::orderBy('created_at')->first();
            return $oldest
                ? "The oldest user is {$oldest->name} ({$oldest->email}), created on {$oldest->created_at->format('Y-m-d')}."
                : 'There are no users yet.';
        }
        if (str_contains($q, 'new users') || str_contains($q, 'this month') || str_contains($q, 'joined')) {
            return "{$thisMonth} users joined in {$monthName}.";
        }
        if (str_contains($q, 'how many') || str_contains($q, 'total') || str_contains($q, 'count')) {
            return "There are {$total} users in total ({$active} active, {$inactive} inactive, {$admins} admins).";
        }

        return "I can answer questions from the live user data, for example: \"How many users are there?\", \"How many admins?\", \"How many active users?\", \"How many new users this month?\", \"Who is the newest user?\" Right now there are {$total} users in total.";
    }

    /**
     * Real AI provider path (Gemini free tier). Only called when a
     * GEMINI_API_KEY is set in the environment. Returns null on any
     * failure so the caller falls back to the offline answer.
     * No key is stored in code — it is read from the environment only.
     */
    protected function askProvider(string $question, string $offlineAnswer): ?string
    {
        $key = config('services.gemini.key');
        if (! $key) {
            return null;
        }

        $context = "You are answering questions about a user database. "
            ."Live counts: total users, active users, inactive users, admins, "
            ."and users who joined this month are in this offline summary: {$offlineAnswer} "
            ."Answer the user's question briefly, using only those facts. "
            ."If the question cannot be answered from the facts, say so.";

        try {
            $response = Http::timeout(15)->post(
                'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key='.$key,
                [
                    'contents' => [
                        ['parts' => [['text' => $context."\n\nUser question: ".$question]]],
                    ],
                ]
            );

            if (! $response->successful()) {
                return null;
            }

            $text = $response->json('candidates.0.content.parts.0.text');

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
