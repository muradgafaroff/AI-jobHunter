<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenAIService
{
    public function generateCV(string $job, string $cv, string $language = 'English'): string
{
    $prompt = "
You are a professional recruiter.
Please answer in {$language}.

Job description:
{$job}

Candidate profile:
{$cv}

Tasks:
1. Rewrite the CV to better match the job (do not lie).
2. Write a short professional cover letter.
3. List 3 ATS keywords.
";

    $response = Http::withToken(config('services.openai.key'))
        ->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.3,
        ]);

    return $response['choices'][0]['message']['content'] ?? 'Error';
}

}
