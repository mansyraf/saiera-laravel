<?php

namespace App\Services;

use App\Models\Repair;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $endpoint;
    protected ?string $availableModel = null;
    protected string $apiKey;
    protected int $maxRetries = 3;
    protected int $timeout = 30;

    public function __construct()
    {
        // Validate API key exists before proceeding
        $this->apiKey = config('services.gemini.key');
        if (empty($this->apiKey)) {
            Log::error('GEMINI_API_KEY is not configured in .env file');
            throw new \Exception('Gemini API key is not configured. Please add GEMINI_API_KEY to your .env file.');
        }

        // Dynamically determine the available model
        $this->availableModel = $this->getAvailableModel();
        $this->endpoint = "https://generativelanguage.googleapis.com/v1/models/{$this->availableModel}:generateContent";
    }

    /**
     * List available models and pick the first one that supports generateContent
     */
    private function getAvailableModel(): string
    {
        try {
            $response = Http::timeout(10)->get(
                'https://generativelanguage.googleapis.com/v1/models?key=' . $this->apiKey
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
                        Log::info('Using Gemini model: ' . $modelId);
                        return $modelId;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Could not fetch available Gemini models', ['error' => $e->getMessage()]);
        }

        // Fallback to gemini-pro if we can't determine
        Log::warning('Falling back to gemini-pro model');
        return 'gemini-pro';
    }

    /**
     * CONTEXTUAL DIAGNOSIS METHOD - Uses conversation history & chat context
     * This method is used during the diagnosis phase where users ask questions
     * and the AI can reference previous messages to provide context-aware responses.
     * 
     * @param Repair $repair The repair record
     * @param string $userMessage The user's current message
     * @param array $images Optional image paths
     * @return string AI response (usually JSON format)
     * @throws \Exception If API key is missing or request fails
     */
    public function diagnose(Repair $repair, string $userMessage, array $images = []): string
    {
        $prompt = $this->buildDiagnosisPrompt($repair, $userMessage);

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

        Log::info('Diagnosis request started', [
            'repair_id' => $repair->id,
            'message_length' => strlen($userMessage),
            'has_images' => count($images) > 0,
        ]);

        // Add small delay to avoid rate limiting (500ms)
        usleep(500000);

        return $this->executeApiRequest($payload, 'diagnosis');
    }

    /**
     * STATELESS REPAIR STEPS METHOD - Deterministic & cacheable
     * This method generates repair steps based ONLY on the diagnosed issue.
     * Same input (diagnosed issue) ALWAYS produces same output.
     * No conversation history is used - this ensures deterministic behavior.
     * 
     * @param Repair $repair The repair record (used for device info)
     * @param string $diagnosedIssue The diagnosed problem (from diagnosis phase)
     * @return string JSON response with repair steps
     * @throws \Exception If API key is missing or request fails
     */
    public function generateRepairStepsStateless(Repair $repair, string $diagnosedIssue): string
    {
        // Build a deterministic prompt that doesn't depend on conversation history
        $prompt = $this->buildRepairStepsPrompt($repair, $diagnosedIssue);

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $prompt]
                    ],
                ],
            ],
        ];

        Log::info('Repair steps generation request started', [
            'repair_id' => $repair->id,
            'diagnosed_issue_length' => strlen($diagnosedIssue),
        ]);

        $response = $this->executeApiRequest($payload, 'repair_steps');

        // Validate JSON response
        $this->validateJsonResponse($response, 'repair_steps');

        Log::info('Repair steps generation completed', [
            'repair_id' => $repair->id,
            'response_length' => strlen($response),
        ]);

        return $response;
    }

    /**
     * Streaming version - same as diagnose but optimized for streaming
     * Currently returns full response (streaming to frontend requires SSE)
     */
    public function diagnoseWithStreaming(Repair $repair, string $userMessage, array $images = []): string
    {
        // For now, this calls the same diagnose method
        // In the future, you can upgrade to use streaming API with Server-Sent Events
        return $this->diagnose($repair, $userMessage, $images);
    }

    /**
     * Get streaming response callback for Server-Sent Events
     * Returns a callback function that outputs response chunks
     */
    public function getStreamingResponse(Repair $repair, string $userMessage, array $images = []): string
    {
        return $this->diagnoseWithStreaming($repair, $userMessage, $images);
    }

    /**
     * INTERNAL: Execute API request with retry logic and error handling
     * Handles rate limiting (429), timeouts, and validation errors
     * 
     * @param array $payload Request payload
     * @param string $phase 'diagnosis' or 'repair_steps' (for logging)
     * @return string API response text
     * @throws \Exception If all retries fail or response is invalid
     */
    private function executeApiRequest(array $payload, string $phase = 'diagnosis'): string
    {
        $attempt = 0;

        while ($attempt < $this->maxRetries) {
            try {
                $response = Http::timeout($this->timeout)->post(
                    $this->endpoint . '?key=' . $this->apiKey,
                    $payload
                );

                Log::debug('Gemini API Response', [
                    'phase' => $phase,
                    'status' => $response->status(),
                    'endpoint' => $this->endpoint,
                    'attempt' => $attempt + 1,
                    'max_retries' => $this->maxRetries,
                ]);

                // If successful, extract and return result
                if ($response->successful()) {
                    $result = $response->json('candidates.0.content.parts.0.text');
                    if (empty($result)) {
                        Log::error('Gemini API Empty Response', [
                            'phase' => $phase,
                            'response' => $response->json(),
                        ]);
                        throw new \Exception('Empty response from Gemini API');
                    }
                    return $result;
                }

                // If 429 (rate limit), retry with exponential backoff
                if ($response->status() === 429) {
                    $attempt++;
                    if ($attempt < $this->maxRetries) {
                        $waitTime = 2 ** $attempt; // 2, 4, 8 seconds
                        Log::warning('Gemini API rate limited (429), retrying', [
                            'phase' => $phase,
                            'attempt' => $attempt,
                            'max_retries' => $this->maxRetries,
                            'wait_seconds' => $waitTime,
                        ]);
                        sleep($waitTime);
                        continue;
                    }
                    throw new \Exception('Gemini API rate limit exceeded after ' . $this->maxRetries . ' attempts');
                }

                // Other HTTP errors
                Log::error('Gemini API Error', [
                    'phase' => $phase,
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'attempt' => $attempt + 1,
                ]);
                throw new \Exception('Gemini API error: ' . $response->status() . ' - ' . $response->body());
            } catch (\Exception $e) {
                $attempt++;
                if ($attempt >= $this->maxRetries) {
                    Log::error('Gemini Service Exception - Max retries exceeded', [
                        'phase' => $phase,
                        'error' => $e->getMessage(),
                        'attempts' => $attempt,
                    ]);
                    throw $e;
                }
                Log::warning('Gemini Service Exception - Retrying', [
                    'phase' => $phase,
                    'error' => $e->getMessage(),
                    'attempt' => $attempt,
                ]);
            }
        }

        throw new \Exception('Gemini API request failed after ' . $this->maxRetries . ' attempts');
    }

    /**
     * INTERNAL: Validate JSON response format
     * Ensures response is valid JSON and has expected structure
     * 
     * @param string $response Raw response text
     * @param string $phase 'diagnosis' or 'repair_steps'
     * @throws \Exception If JSON is invalid
     */
    private function validateJsonResponse(string $response, string $phase = 'diagnosis'): bool
    {
        try {
            // Clean markdown code fences if present
            $cleaned = preg_replace('/^```json\s*/', '', $response);
            $cleaned = preg_replace('/^```\s*/', '', $cleaned);
            $cleaned = preg_replace('/\s*```$/', '', $cleaned);
            $cleaned = trim($cleaned);

            // Attempt to decode JSON
            $decoded = json_decode($cleaned, true, depth: 512, flags: JSON_THROW_ON_ERROR);

            if (!is_array($decoded) && !is_object($decoded)) {
                Log::warning('Invalid JSON structure - not object/array', [
                    'phase' => $phase,
                    'type' => gettype($decoded),
                ]);
                return false;
            }

            Log::debug('JSON response validated successfully', [
                'phase' => $phase,
                'type' => is_array($decoded) ? 'array' : 'object',
            ]);

            return true;
        } catch (\JsonException $e) {
            Log::error('Invalid JSON in API response', [
                'phase' => $phase,
                'error' => $e->getMessage(),
                'response_preview' => substr($response, 0, 200),
            ]);
            throw new \Exception('Invalid JSON response from Gemini: ' . $e->getMessage());
        }
    }

    /* =====================
     | PROMPT ENGINEERING
     ===================== */

    /**
     * Build prompt for CONTEXTUAL diagnosis phase
     * Used when AI needs to reference previous messages
     */
    private function buildDiagnosisPrompt(Repair $repair, string $userMessage): string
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

    /**
     * Build prompt for STATELESS repair steps generation
     * Used to generate repair steps - same input always produces same output
     * No conversation history to ensure deterministic behavior
     */
    private function buildRepairStepsPrompt(Repair $repair, string $diagnosedIssue): string
    {
        return <<<PROMPT
You are SAiERA, an AI-powered repair assistant. Generate specific repair steps based on a diagnosed issue.

DEVICE INFORMATION:
- Device Type: {$repair->device_type}
- Brand: {$repair->brand}
- Model: {$repair->model ?? 'Not specified'}

DIAGNOSED ISSUE:
{$diagnosedIssue}

Your task: Generate 5-6 specific, actionable repair steps for this EXACT issue.

CRITICAL: Return ONLY a valid JSON array with this exact structure for each step:
[
  {
    "title": "Step Title (3-5 words max)",
    "instruction": "Detailed step-by-step instruction for the user to follow",
    "tools": ["tool1", "tool2", "tool3"],
    "estimated_time": "X mins",
    "risk_warning": "Specific risks or warnings (null if no specific risks)"
  }
]

REQUIREMENTS:
- Each step must be clear, actionable, and safe for DIY repair
- Tools must be realistic and commonly available
- Include specific warnings about risks (electrical, physical damage, data loss, etc.)
- Order steps logically from preparation to testing
- Make steps SPECIFIC to the diagnosed issue, not generic
- Be very specific with tool names and instructions
- Risk warnings should be null if there's no specific risk for that step
- Use null for risk_warning field if there are no specific risks
- Generate steps that match the device type and diagnosed issue

IMPORTANT: Return ONLY the JSON array. No other text. No code blocks. Just raw JSON.
PROMPT;
    }

    /**
     * Build prompt for diagnostic questions (for question generation)
     * Used to generate diagnostic questions based on reported problem
     */
    private function buildDiagnosticQuestionsPrompt(Repair $repair): string
    {
        return <<<PROMPT
You are a device repair diagnostic assistant. Generate diagnostic questions for a customer's device issue.

Device: {$repair->device_type}
Brand: {$repair->brand}
Reported Problem: {$repair->problem_description}

Your task: Generate exactly 5 diagnostic questions that help identify the root cause of THIS SPECIFIC problem.

CRITICAL: Each question should have 3-4 multiple choice options relevant to the reported issue.

IMPORTANT: Make questions SPECIFIC to the reported problem, NOT generic. For example:
- If about keyboard: ask about specific keys, responsiveness, physical damage
- If about battery: ask about charging, power, usage time
- If about display: ask about cracks, colors, brightness
- If about overheating: ask about fan noise, thermal paste, dust

Return ONLY a valid JSON array with NO markdown formatting, no code blocks, just raw JSON:
[{"question": "...", "options": ["option1", "option2", "option3", "option4"]}]

CRITICAL: Return ONLY the JSON array. No other text. No explanation.
PROMPT;
    }

    /**
     * Build prompt for diagnostic results analysis
     * Analyze answers and determine likely issue, confidence, risk level
     */
    private function buildDiagnosisResultsPrompt(Repair $repair, array $diagnosisResults): string
    {
        $context = "Device: {$repair->device_type} {$repair->brand}\n";
        $context .= "Reported Problem: {$repair->problem_description}\n\n";
        $context .= "Diagnostic Answers:\n";
        
        if (is_array($diagnosisResults)) {
            foreach ($diagnosisResults as $result) {
                $context .= "Q: {$result['question']}\n";
                $context .= "A: {$result['answer']}\n\n";
            }
        }

        return <<<PROMPT
You are an expert device repair technician analyzing diagnostic information.

{$context}

Based on this information, provide a repair diagnosis. Analyze the reported problem and answers to determine:
1. The most likely issue (specific and detailed)
2. Confidence in this diagnosis (0-100 percentage)
3. Risk level of DIY repair (low/medium/high)
4. Recommended repair path (diy or technician)

Return ONLY a valid JSON object with NO markdown, NO code blocks, just raw JSON:
{"likely_issue": "specific issue description", "confidence_percentage": NUMBER, "risk_level": "low|medium|high", "recommended_path": "diy|technician"}

Be specific about the likely issue based on the reported problem and answers. For example:
- If problem is about keyboard, suggest keyboard-specific issues
- If about battery, suggest battery issues
- If about display, suggest display issues

CRITICAL: Return ONLY the JSON object. No other text.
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
