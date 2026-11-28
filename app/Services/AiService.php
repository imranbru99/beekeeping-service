<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'hive installation asheville backyard',
            'a' => 'Combwright assesses the site, sets stands, and installs nucs or packages with orientation notes. Call (828) 555-0191.',
        ],
        [
            'q' => 'seasonal management mite treatment',
            'a' => 'Managed accounts get inspection visits and mite plans logged on each hive record.',
        ],
        [
            'q' => 'swarm capture rehome bees',
            'a' => 'In-season we capture accessible swarms and can discuss rehoming or keeping bees on-site.',
        ],
        [
            'q' => 'pollination orchard garden placement',
            'a' => 'Short-term hive drops for orchards and gardens include placement maps and pickup windows.',
        ],
        [
            'q' => 'queen replacement aggressive colony',
            'a' => 'We evaluate brood and temperament, then introduce marked queens with follow-up checks.',
        ],
        [
            'q' => 'cost price how much per hive',
            'a' => 'Pricing depends on hive count and visit frequency. Installs and management are quoted after a site consult.',
        ],
        [
            'q' => 'hendersonville weaverville black mountain area',
            'a' => 'We serve Asheville, Hendersonville, Weaverville, Black Mountain, and nearby WNC communities.',
        ],
        [
            'q' => 'beginner mentoring equipment smoker',
            'a' => 'Equipment mentoring teaches safe inspections while we still maintain the health log.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Combwright Apiary Care. We manage hive installs, seasonal care, and swarm capture across Western North Carolina. Ask about visits — or call (828) 555-0191.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Combwright Apiary Care assistant for an Asheville, NC beekeeping service. Be concise about hive installs, mites, and swarm capture. Never invent pesticide or illegal advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Combwright Apiary Care assistant for an Asheville, NC beekeeping service. Be concise about hive installs, mites, and swarm capture. Never invent pesticide or illegal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
