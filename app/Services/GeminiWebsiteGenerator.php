<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiWebsiteGenerator
{
    public function generate(array $business, array $evidence): array
    {
        return $this->call(
            $this->prompt($business, $evidence, 'Create a complete website.')
        );
    }

    public function regenerate(
        array $business,
        array $evidence,
        string $sectionKey,
        string $current
    ): array {
        return $this->call(
            $this->prompt(
                $business,
                $evidence,
                "Regenerate section {$sectionKey}. Current content: {$current}"
            )
        );
    }

    private function prompt(array $business, array $evidence, string $task): string
    {
        return "Create accurate small-business website content.

Never invent business facts, prices, phone numbers, addresses,
opening hours, reviews, awards or guarantees.
Use only owner-provided information and evidence.
Ask questions when information is missing.
Return valid JSON only.

BUSINESS:
" . json_encode($business, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "

EVIDENCE:
" . json_encode($evidence, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "

TASK: {$task}

Return:
{
  \"sections\": [
    {\"key\":\"hero\",\"title\":\"...\",\"content\":\"...\"},
    {\"key\":\"about\",\"title\":\"...\",\"content\":\"...\"},
    {\"key\":\"services\",\"title\":\"...\",\"content\":\"...\"},
    {\"key\":\"contact\",\"title\":\"...\",\"content\":\"...\"}
  ],
  \"questions\": [],
  \"conflicts\": []
}";
    }

    private function call(string $prompt): array
    {
        $key = config('services.gemini.key');

        if (!$key) {
            throw new \RuntimeException('Gemini API key missing.');
        }

        $model = config('services.gemini.model', 'gemini-2.0-flash');

        $response = Http::withHeaders([
            'x-goog-api-key' => $key,
        ])
            ->acceptJson()
            ->timeout(90)
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                        'responseMimeType' => 'application/json'
                    ]
                ]
            );

        $response->throw();

        $text = $response->json('candidates.0.content.parts.0.text', '{}');
        $data = json_decode($text, true);

        if (!is_array($data)) {
            throw new \RuntimeException('AI returned invalid JSON.');
        }

        return $data;
    }
}
