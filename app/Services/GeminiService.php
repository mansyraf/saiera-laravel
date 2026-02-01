<?php

namespace App\Services;

use App\Models\Repair;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $endpoint;
    protected ?string $availableModel = null;

    public function __construct()
    {
        // Dynamically determine the available model
        $this->availableModel = $this->getAvailableModel();
        $this->endpoint = "https://generativelanguage.googleapis.com/v1/models/{$this->availableModel}:generateContent";
    }

    /**
     * List available models and pick the first one that supports generateContent
     */
    private function getAvailableModel(): string
    {
        $apiKey = config('services.gemini.key');
        
        try {
            $response = Http::timeout(10)->get(
                'https://generativelanguage.googleapis.com/v1/models?key=' . $apiKey
            );

            if ($response->successful()) {
                $models = $response->json('models', []);
                
                Log::debug('Available Gemini Models', ['models' => array_map(fn($m) => $m['name'] ?? 'unknown', $models)]);

                // Look for models that support generateContent
                foreach ($models as $model) {
                    $name = $model['name'] ?? '';
                    $methods = $model['supportedGenerationMethods'] ?? [];
                    
                    if (in_array('generateContent', $methods)) {
                        // Extract model name (e.g., "models/gemini-1.5-flash" -> "gemini-1.5-flash")
                        $modelId = str_replace('models/', '', $name);
                        Log::info('Using available model: ' . $modelId);
                        return $modelId;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Could not fetch available models', ['error' => $e->getMessage()]);
        }

        // Fallback to gemini-pro if we can't determine
        Log::warning('Using fallback model: gemini-pro');
        return 'gemini-pro';
    }

    public function diagnose(Repair $repair, string $userMessage, array $images = [])
    {
        $prompt = $this->buildPrompt($repair, $userMessage);

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => array_merge(
                        [['text' => $prompt]],
                        $this->formatImages($images)
                    ),
                ],
            ],
        ];

        $apiKey = config('services.gemini.key');
        if (!$apiKey) {
            throw new \Exception('Gemini API key is not configured. Please add GEMINI_API_KEY to your .env file.');
        }

        // Add small delay to avoid rate limiting (500ms)
        usleep(500000);

        try {
            $maxRetries = 3;
            $attempt = 0;
            
            while ($attempt < $maxRetries) {
                $response = Http::timeout(30)->post(
                    $this->endpoint . '?key=' . $apiKey,
                    $payload
                );

                Log::debug('Gemini API Response', [
                    'status' => $response->status(),
                    'endpoint' => $this->endpoint,
                    'attempt' => $attempt + 1,
                ]);

                // If successful, return result
                if ($response->successful()) {
                    $result = $response->json('candidates.0.content.parts.0.text');
                    if (!$result) {
                        Log::error('Gemini API Empty Response', ['response' => $response->json()]);
                        throw new \Exception('Empty response from Gemini API');
                    }
                    return $result;
                }

                // If 429 (rate limit), retry with exponential backoff
                if ($response->status() === 429) {
                    $attempt++;
                    if ($attempt < $maxRetries) {
                        $waitTime = 2 ** $attempt; // 2, 4, 8 seconds
                        Log::warning('Gemini API rate limited (429), retrying in ' . $waitTime . 's', [
                            'attempt' => $attempt,
                            'maxRetries' => $maxRetries,
                        ]);
                        sleep($waitTime);
                        continue;
                    }
                }

                // Other errors
                Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'attempt' => $attempt + 1,
                ]);
                throw new \Exception('Gemini API error: ' . $response->status());
            }

            throw new \Exception('Gemini API rate limit exceeded after ' . $maxRetries . ' attempts');
        } catch (\Exception $e) {
            Log::error('Gemini Service Exception', ['message' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Streaming version - same as diagnose but optimized for streaming
     * Currently returns full response (streaming to frontend requires SSE)
     */
    public function diagnoseWithStreaming(Repair $repair, string $userMessage, array $images = [])
    {
        // For now, this calls the same diagnose method
        // In the future, you can upgrade to use streaming API with Server-Sent Events
        return $this->diagnose($repair, $userMessage, $images);
    }

    /**
     * Get streaming response callback for Server-Sent Events
     * Returns a callback function that outputs response chunks
     */
    public function getStreamingResponse(Repair $repair, string $userMessage, array $images = [])
    {
        $prompt = $this->buildPrompt($repair, $userMessage);

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => array_merge(
                        [['text' => $prompt]],
                        $this->formatImages($images)
                    ),
                ],
            ],
        ];

        $apiKey = config('services.gemini.key');
        if (!$apiKey) {
            throw new \Exception('Gemini API key is not configured.');
        }

        try {
            $maxRetries = 3;
            $attempt = 0;
            
            while ($attempt < $maxRetries) {
                $response = Http::timeout(60)->post(
                    $this->endpoint . '?key=' . $apiKey,
                    $payload
                );

                if ($response->successful()) {
                    $text = $response->json('candidates.0.content.parts.0.text');
                    if (!$text) {
                        throw new \Exception('Empty response from Gemini API');
                    }
                    return $text;
                }

                // If 429 (rate limit), retry with exponential backoff
                if ($response->status() === 429) {
                    $attempt++;
                    if ($attempt < $maxRetries) {
                        $waitTime = 2 ** $attempt; // 2, 4, 8 seconds
                        Log::warning('Gemini Streaming API rate limited (429), retrying in ' . $waitTime . 's', [
                            'attempt' => $attempt,
                            'maxRetries' => $maxRetries,
                        ]);
                        sleep($waitTime);
                        continue;
                    }
                }

                // Other errors
                Log::error('Gemini Streaming API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'attempt' => $attempt + 1,
                ]);
                throw new \Exception('Gemini API error: ' . $response->status());
            }

            throw new \Exception('Gemini API rate limit exceeded after ' . $maxRetries . ' attempts');
        } catch (\Exception $e) {
            Log::error('Gemini Streaming Exception', ['message' => $e->getMessage()]);
            throw $e;
        }
    }

    /* =====================
     | PROMPT ENGINEERING
     ===================== */
    private function buildPrompt(Repair $repair, string $userMessage): string
    {
        return <<<PROMPT
You are SAiERA, an AI-powered electronics repair assistant. Your role is to help diagnose and fix laptop issues.

Device: {$repair->device_type}
Brand: {$repair->brand}

ROOT PROBLEM (Main Issue - Do NOT deviate from this):
{$repair->problem_description}

User's current message/question:
{$userMessage}

CRITICAL INSTRUCTIONS - STAY FOCUSED ON ROOT PROBLEM:
1. This repair session is ONLY about the root problem above
2. If user asks about something unrelated, REJECT it and redirect them to the root problem
3. Do NOT diagnose multiple issues or switch topics
4. Example: If root is "keyboard key broken" and user asks about "screen issue", respond with:
   {"redirect": "Your repair is for keyboard key issues. Please ask only about the keyboard problem."}

CRITICAL INSTRUCTION: You MUST respond ONLY with valid JSON format. Do not include any text before or after the JSON.

RESPONSE APPROACH:
- Stay focused on the root problem ONLY
- Only include fields that are relevant to answer about the root problem
- Be concise - max 1-2 sentences per field
- If user goes off-topic, use "redirect" field

AVAILABLE JSON FIELDS (include only relevant ones):
{
  "redirect": "Message if user is asking about unrelated issues",
  "title": "Brief title (max 5 words)",
  "diagnosis": "Explanation (1-2 sentences)",
  "components": ["affected_item1", "affected_item2"],
  "possible_causes": ["cause1", "cause2"],
  "recommendations": ["action1", "action2"],
  "urgency": "Low/Medium/High",
  "next_step": "Single specific action (1 sentence max)"
}

EXAMPLES:
- User asks about different issue → {"redirect": "Your repair is for [ROOT PROBLEM]. Please ask only about that."}
- User: "What should I do next?" → {"next_step": "..."}
- User: "What's causing this?" → {"possible_causes": [...], "diagnosis": "..."}
- User provides info about root problem → {"title": "...", "diagnosis": "...", "possible_causes": [...], "recommendations": [...], "urgency": "...", "next_step": "..."}

CRITICAL RULES:
1. ENFORCE ROOT PROBLEM - Do not diagnose anything else
2. Use "redirect" field if user goes off-topic
3. Include ONLY relevant fields
4. Do NOT include numbering (1., 2., 3.) in array items
5. Keep text concise and direct
6. Return ONLY valid JSON with no additional text
7. No elaboration - straight to the point

PROMPT;
    }

    /* =====================
     | IMAGE HANDLING
     ===================== */
    private function formatImages(array $images): array
    {
        return collect($images)->map(function ($path) {
            return [
                'inline_data' => [
                    'mime_type' => 'image/jpeg',
                    'data' => base64_encode(file_get_contents(storage_path('app/' . $path))),
                ],
            ];
        })->toArray();
    }
}
