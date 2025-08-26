<?php

namespace App\Services;

use OpenAI;

class ChatbotService
{
    protected $client;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY'));
    }

    public function chat($message, $context = []) {
        $systemMessage = [
            'role' => 'system',
            'content' => 'You are a helpful assistant. Keep answers brief, clear, and under 10 sentences.'
        ];
    
        $response = $this->client->chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => array_merge([$systemMessage], $context, [
                ['role' => 'user', 'content' => $message]
            ]),
            'temperature' => 0.3,
            'max_tokens' => 100
        ]);
    
        return $response['choices'][0]['message']['content'] ?? "⚠️ No response from AI.";
    }
    
}

