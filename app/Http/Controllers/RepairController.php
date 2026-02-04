<?php

namespace App\Http\Controllers;

// use App\Models\Repair;
// use Illuminate\Http\Request;
// use App\Services\GeminiService;
// use App\AI\PromptEngine;
// use App\AI\DecisionEngine;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Storage;

use App\Models\Repair;
use App\Models\RepairMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\GeminiService;

class RepairController extends Controller
{
    /* =====================
     | INDEX – Repair History
     ===================== */
    public function index(Request $request)
    {
        $query = Repair::where('user_id', Auth::id());

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Search across brand, model, problem_description and id
        if ($request->filled('q')) {
            $term = $request->input('q');
            $query->where(function ($q) use ($term) {
                $q->where('brand', 'like', "%{$term}%")
                  ->orWhere('model', 'like', "%{$term}%")
                  ->orWhere('problem_description', 'like', "%{$term}%")
                  ->orWhere('id', 'like', "%{$term}%");
            });
        }

        // Sorting
        $sort = $request->input('sort');
        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'status') {
            $query->orderBy('status', 'asc')->orderBy('created_at', 'desc');
        } else {
            // default newest first
            $query->latest();
        }

        $repairs = $query->get();

        return view('repairs.index', compact('repairs'));
    }

    /* =====================
     | CREATE – New Repair Form
     ===================== */
    public function create()
    {
        return view('repairs.create');
    }

    /* =====================
     | STORE – Create Repair
     ===================== */
    public function store(Request $request)
    {
        $request->validate([
            'device_type' => 'required|string',
            'brand' => 'required|string|max:100',
            'problem_description' => 'required|string',
        ]);

        $repair = Repair::create([
            'user_id' => Auth::id(),
            'device_type' => $request->device_type,
            'brand' => $request->brand,
            'model' => $request->model,
            'problem_description' => $request->problem_description,
            'status' => 'active',
            'started_at' => now(),
            'workflow_stage' => 'diagnosis',
        ]);

        // Save the user's problem description as the first message
        RepairMessage::create([
            'repair_id' => $repair->id,
            'sender' => 'user',
            'message' => $request->problem_description,
        ]);

        // Get AI response to the problem description
        try {
            $gemini = new GeminiService();
            $aiResponse = $gemini->diagnose($repair, $request->problem_description);

            // Save AI response
            RepairMessage::create([
                'repair_id' => $repair->id,
                'sender' => 'ai',
                'message' => $aiResponse,
            ]);

            // Extract and save suspected components from AI response
            $this->extractAndSaveComponents($repair, $aiResponse);
        } catch (\Exception $e) {
            Log::error('Gemini API Error in Store', [
                'repair_id' => $repair->id,
                'error' => $e->getMessage(),
            ]);

            // Fallback message if AI fails
            RepairMessage::create([
                'repair_id' => $repair->id,
                'sender' => 'ai',
                'message' => 'I encountered an issue processing your problem description. Please try uploading an image or provide more details about the issue.',
            ]);
        }

        // Redirect to diagnosis page instead of show page
        return redirect()
            ->route('repairs.diagnosis', $repair->id)
            ->with('success', 'Repair session started. Please answer the diagnostic questions.');
    }


    /* =====================
     | SHOW – Repair Session
     ===================== */
    public function show(Repair $repair)
    {
        $this->authorizeRepair($repair);

        $messages = $repair->messages()->get();
        $images   = $repair->images()->get();
        $problemDescription = $repair->problem_description;

        return view('repairs.show', compact('repair', 'messages', 'images', 'problemDescription'));
    }

    /* =====================
     | EDIT – Edit Repair Metadata
     ===================== */
    public function edit(Repair $repair)
    {
        $this->authorizeRepair($repair);

        return view('repairs.edit', compact('repair'));
    }

    /* =====================
     | UPDATE – Update Repair
     ===================== */
    public function update(Request $request, Repair $repair)
    {
        $this->authorizeRepair($repair);

        $request->validate([
            'brand' => 'required|string|max:100',
            'problem_description' => 'required|string',
        ]);

        $repair->update($request->only([
            'brand',
            'problem_description',
        ]));

        return redirect()
            ->route('repairs.index')
            ->with('success', 'Repair updated.');
    }

    /* =====================
     | DESTROY – Delete Repair
     ===================== */
    public function destroy(Repair $repair)
    {
        // Allow deletion of abandoned or completed repairs only
        if (!in_array($repair->status, ['abandoned', 'completed'])) {
            return redirect()->back()->with('error', 'Only abandoned or completed repairs can be deleted.');
        }

        // Perform deletion
        $repair->delete();
        return redirect()->route('repairs.index')->with('success', 'Repair permanently deleted.');
    }

    public function abandon(Repair $repair)
    {
        $repair->update(['status' => 'abandoned']);
        return redirect()->route('repairs.index')->with('success', 'Repair marked as abandoned.');
    }



    /* =====================
     | PAUSE – Pause Repair
     ===================== */
    public function pause(Repair $repair)
    {
        $this->authorizeRepair($repair);

        if ($repair->status !== 'completed') {
            $repair->update(['status' => 'paused']);
        }

        return redirect()
            ->route('repairs.index')
            ->with('info', 'Repair paused.');
    }

    /* =====================
     | RESUME – Resume Repair
     ===================== */
    public function resume(Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Cannot resume abandoned repairs
        if ($repair->status === 'abandoned') {
            return redirect()->back()->with('error', 'Abandoned repairs cannot be resumed.');
        }

        // Can only resume from paused status
        if ($repair->status !== 'paused') {
            return redirect()->back()->with('error', 'Only paused repairs can be resumed.');
        }

        // Check if repair can actually be resumed based on workflow
        if (!$repair->canResume()) {
            return redirect()->back()->with('error', 'This repair cannot be resumed from its current stage.');
        }

        // Update status and last activity
        $repair->update([
            'status' => 'active',
            'last_activity' => now(),
        ]);

        // Redirect to appropriate workflow stage
        if ($repair->workflow_stage === 'diagnosis') {
            return redirect()->route('repairs.diagnosis', $repair);
        } elseif ($repair->workflow_stage === 'repair_steps') {
            return redirect()->route('repairs.repair-steps', $repair);
        }

        return redirect()->route('repairs.index');
    }

    /* =====================
     | FINISH – Complete Repair
     ===================== */
    public function finish(Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Store diagnosis summary if in diagnosis workflow
        $diagnosisSummary = null;
        if ($repair->workflow_stage === 'diagnosis_result') {
            $diagnosisSummary = [
                'issue' => $repair->likely_issue,
                'confidence' => $repair->confidence_percentage,
                'risk_level' => $repair->risk_level,
                'path' => $repair->recommended_path,
                'ended_at' => now(),
            ];
        }

        $repair->update([
            'status' => 'completed',
            'completed_at' => now(),
            'last_activity' => now(),
            'diagnosis_summary' => $diagnosisSummary,
            'workflow_stage' => 'summary',
        ]);

        return redirect()
            ->route('repairs.index')
            ->with('success', 'Repair completed.');
    }

    /* =====================
     | AUTH CHECK (PRIVATE)
     ===================== */
    private function authorizeRepair(Repair $repair)
    {
        if ($repair->user_id !== Auth::id()) {
            abort(403);
        }
    }

    /* =====================
     | CHAT STREAM – Server-Sent Events Streaming
     ===================== */
    public function chatStream(Request $request, Repair $repair, GeminiService $gemini)
    {
        $this->authorizeRepair($repair);

        $request->validate([
            'message' => 'nullable|string',
            'image'   => 'nullable|image|max:5120',
        ]);

        $imagePaths = [];
        $imagePath = null;

        // Save image if exists
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('repair_images');
            $imagePaths[] = $imagePath;
        }

        // Save user message with image if exists
        if ($request->message || $imagePath) {
            $repair->messages()->create([
                'sender' => 'user',
                'message' => $request->message ?? '',
                'image_path' => $imagePath,
            ]);
        }

        // Return streaming response
        return response()->stream(function () use ($gemini, $repair, $request, $imagePaths) {
            try {
                // Get the AI response
                $aiReply = $gemini->getStreamingResponse(
                    $repair,
                    $request->message ?? '',
                    $imagePaths
                );

                // Save AI response (store the full JSON response)
                $repair->messages()->create([
                    'sender' => 'ai',
                    'message' => $aiReply,
                ]);

                // Parse JSON and stream formatted response
                $this->streamFormattedResponse($aiReply);

            } catch (\Exception $e) {
                echo "data: " . json_encode(['error' => $e->getMessage()]) . "\n\n";
                flush();
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
        ]);
    }

    /**
     * Stream formatted JSON response from AI
    /**
     * Stream formatted JSON response from AI
     */
    private function streamFormattedResponse(string $jsonResponse)
    {
        try {
            $data = json_decode($jsonResponse, true);
            
            if (!is_array($data)) {
                throw new \Exception('Invalid JSON response from AI');
            }

            // Send structured data for frontend to render
            echo "data: " . json_encode(['type' => 'structured', 'data' => $data]) . "\n\n";
            flush();

            echo "data: " . json_encode(['done' => true]) . "\n\n";
            flush();
        } catch (\Exception $e) {
            Log::error('JSON Parse Error', ['error' => $e->getMessage(), 'response' => $jsonResponse]);
            // Fallback to plain text if JSON parsing fails
            echo "data: " . json_encode(['type' => 'plain', 'text' => $jsonResponse]) . "\n\n";
            flush();
            echo "data: " . json_encode(['done' => true]) . "\n\n";
            flush();
        }
    }

    /**
     * Chat endpoint (non-streaming)
     */
    public function chat(Request $request, Repair $repair, GeminiService $gemini)
    {
        $this->authorizeRepair($repair);

        $request->validate([
            'message' => 'nullable|string',
            'image'   => 'nullable|image|max:5120',
        ]);

        $imagePaths = [];

        // Save image if exists
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('repair_images');

            $repair->images()->create([
                'image_path' => $path,
            ]);

            $imagePaths[] = $path;
        }

        // Save user message if exists
        if ($request->message) {
            $repair->messages()->create([
                'sender' => 'user',
                'message' => $request->message,
            ]);
        }

        try {
            // Call Gemini (text + image) with streaming
            $aiReply = $gemini->diagnoseWithStreaming(
                $repair,
                $request->message ?? '',
                $imagePaths
            );

            // Save AI response
            $repair->messages()->create([
                'sender' => 'ai',
                'message' => $aiReply,
            ]);

            return response()->json([
                'reply' => $aiReply,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Error communicating with AI service: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Extract components from AI JSON response and save to repair.suspected_components
     */
    private function extractAndSaveComponents(Repair $repair, string $aiResponse): void
    {
        try {
            // Clean response of markdown code fences
            $cleanResponse = preg_replace('/^```json\s*/', '', $aiResponse);
            $cleanResponse = preg_replace('/^```\s*/', '', $cleanResponse);
            $cleanResponse = preg_replace('/\s*```$/', '', $cleanResponse);
            $cleanResponse = trim($cleanResponse);

            // Try to parse as JSON
            if (substr($cleanResponse, 0, 1) === '{') {
                $jsonData = json_decode($cleanResponse, true);

                // Extract components array if it exists
                if (is_array($jsonData) && isset($jsonData['components']) && is_array($jsonData['components'])) {
                    $components = $jsonData['components'];
                    
                    // Save as comma-separated string
                    $repair->update([
                        'suspected_components' => implode(', ', $components),
                    ]);
                    
                    Log::info('Saved suspected components for repair', [
                        'repair_id' => $repair->id,
                        'components' => implode(', ', $components),
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::warning('Could not extract components from AI response', [
                'repair_id' => $repair->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /* =====================
     | DIAGNOSIS WORKFLOW
     ===================== */

    /**
     * Show diagnosis page with AI questions
     */
    public function diagnosis(Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Cannot access diagnosis for completed/abandoned repairs
        if ($repair->status === 'completed' || $repair->status === 'abandoned') {
            return redirect()->route('repairs.show', $repair);
        }

        // Update last activity
        $repair->updateLastActivity();

        // Generate diagnosis questions using AI if not already stored
        if (empty($repair->diagnosis_questions)) {
            $this->generateDiagnosisQuestions($repair);
        }

        $allQuestions = $repair->diagnosis_questions ?? [];
        $currentQuestionIndex = $repair->diagnosis_results ? count($repair->diagnosis_results) : 0;

        if ($currentQuestionIndex >= count($allQuestions)) {
            return redirect()->route('repairs.diagnosis-result', $repair);
        }

        $currentQuestion = $allQuestions[$currentQuestionIndex];

        return view('repairs.diagnosis', compact('repair', 'currentQuestion', 'currentQuestionIndex', 'allQuestions'));
    }

    /**
     * Submit diagnosis answer and move to next question
     */
    public function submitDiagnosis(Request $request, Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Ensure repair is active
        if ($repair->status !== 'active') {
            return redirect()->route('repairs.show', $repair)->with('error', 'Repair is not active.');
        }

        $request->validate([
            'answer' => 'required|string',
            'question_index' => 'required|integer',
        ]);

        // Store the answer
        $diagnosisResults = $repair->diagnosis_results ?? [];
        $allQuestions = $repair->diagnosis_questions ?? [];

        if ($request->question_index < count($allQuestions)) {
            $diagnosisResults[] = [
                'question' => $allQuestions[$request->question_index]['question'],
                'answer' => $request->answer,
            ];

            $repair->update([
                'diagnosis_results' => $diagnosisResults,
                'last_activity' => now(),
            ]);
        }

        // Check if all questions are answered
        if (count($diagnosisResults) >= count($allQuestions)) {
            // Generate diagnosis results from AI
            $this->generateDiagnosisResults($repair);
            return redirect()->route('repairs.diagnosis-result', $repair);
        }

        return redirect()->route('repairs.diagnosis', $repair);
    }

    /**
     * Show diagnosis result
     */
    public function diagnosisResult(Repair $repair)
    {
        $this->authorizeRepair($repair);

        // If no diagnosis results, redirect to diagnosis
        if (empty($repair->diagnosis_results)) {
            return redirect()->route('repairs.diagnosis', $repair);
        }

        return view('repairs.diagnosis-result', compact('repair'));
    }

    /**
     * Generate diagnosis questions using AI
     */
    private function generateDiagnosisQuestions(Repair $repair): void
    {
        try {
            $gemini = new GeminiService();
            
            // Use Gemini service to call the AI with the diagnostic questions prompt
            // Build prompt inline to avoid complexity
            $prompt = "You are a device repair diagnostic assistant. A user reported this problem with their {$repair->device_type}: \"{$repair->problem_description}\"

Generate exactly 5 diagnostic questions that will help identify the root cause of this specific problem. Each question should have 3-4 multiple choice options that are relevant to the reported issue.

IMPORTANT: Make questions specific to the reported problem, NOT generic. For example:
- If about keyboard: ask about specific keys, responsiveness, physical damage
- If about battery: ask about charging, power, usage time
- If about display: ask about cracks, colors, brightness
- If about overheating: ask about fan noise, thermal paste, dust

Return ONLY a valid JSON array with NO markdown formatting, no code blocks, just raw JSON:
[{\"question\": \"...\", \"options\": [\"option1\", \"option2\", \"option3\", \"option4\"]}]";

            // Call the AI service to generate questions
            $aiResponse = $gemini->diagnose($repair, $prompt);
            
            Log::debug('Diagnosis questions generated from AI', [
                'repair_id' => $repair->id,
                'response_length' => strlen($aiResponse),
            ]);

            // Clean and parse the response
            $cleanResponse = preg_replace('/^```json\s*/', '', $aiResponse);
            $cleanResponse = preg_replace('/^```\s*/', '', $cleanResponse);
            $cleanResponse = preg_replace('/\s*```$/', '', $cleanResponse);
            $cleanResponse = trim($cleanResponse);
            
            // Try to parse as JSON
            $questions = json_decode($cleanResponse, true);
            
            // Validate response is an array
            if (!is_array($questions) || empty($questions)) {
                Log::warning('Invalid diagnosis questions format from AI - using fallback', [
                    'repair_id' => $repair->id,
                    'response_preview' => substr($aiResponse, 0, 200),
                ]);
                $this->generateFallbackDiagnosisQuestions($repair);
                return;
            }
            
            // Ensure we have exactly 5 questions with proper structure
            $questions = array_slice($questions, 0, 5);
            
            foreach ($questions as &$q) {
                if (!isset($q['question']) || !isset($q['options'])) {
                    Log::warning('Invalid question format - missing question or options', [
                        'repair_id' => $repair->id,
                    ]);
                    throw new \Exception('Question format invalid');
                }
                $q['options'] = (array) $q['options'];
                if (count($q['options']) < 2) {
                    $q['options'] = ['Yes', 'No', 'Sometimes', 'Not sure'];
                }
            }

            $repair->update(['diagnosis_questions' => $questions]);
            Log::info('Diagnosis questions successfully generated', [
                'repair_id' => $repair->id,
                'question_count' => count($questions),
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating diagnosis questions', [
                'repair_id' => $repair->id,
                'error' => $e->getMessage(),
            ]);
            
            // Fallback to generic questions if AI fails
            $this->generateFallbackDiagnosisQuestions($repair);
        }
    }

    /**
     * Fallback questions if AI generation fails
     */
    private function generateFallbackDiagnosisQuestions(Repair $repair): void
    {
        $questions = [
            [
                'question' => 'When did this problem start?',
                'options' => ['Today', 'This week', 'This month', 'Over a month ago']
            ],
            [
                'question' => 'Does the ' . $repair->device_type . ' power on?',
                'options' => ['Yes, works normally', 'Powers on but has issues', 'No power at all', 'Intermittent']
            ],
            [
                'question' => 'What triggers the problem?',
                'options' => ['Always happens', 'Happens sometimes', 'Happens under specific conditions', 'Not sure']
            ],
            [
                'question' => 'Have there been any physical changes?',
                'options' => ['Dropped/impact', 'Spilled liquid', 'Opened it up', 'No changes']
            ],
            [
                'question' => 'Any error messages or unusual behavior?',
                'options' => ['Yes, multiple issues', 'One specific error', 'Just malfunction', 'No additional signs']
            ]
        ];

        $repair->update(['diagnosis_questions' => $questions]);
    }

    /**
     * Generate diagnosis results using AI analysis
     */
    private function generateDiagnosisResults(Repair $repair): void
    {
        try {
            $gemini = new GeminiService();
            
            // Build comprehensive context from all answers
            $context = "Device: {$repair->device_type} {$repair->brand}\n";
            $context .= "Reported Problem: {$repair->problem_description}\n\n";
            $context .= "Diagnostic Answers:\n";
            
            if ($repair->diagnosis_results && is_array($repair->diagnosis_results)) {
                foreach ($repair->diagnosis_results as $result) {
                    $context .= "Q: {$result['question']}\n";
                    $context .= "A: {$result['answer']}\n\n";
                }
            }

            // Create a prompt that asks the AI to analyze and provide diagnosis
            $prompt = "You are an expert device repair technician analyzing diagnostic information.

{$context}

Based on this information, provide a repair diagnosis. Analyze the reported problem and answers to determine:
1. The most likely issue (specific and detailed)
2. Confidence in this diagnosis (0-100)
3. Risk level of DIY repair (low/medium/high)
4. Recommended repair path (diy or technician)

Return ONLY a valid JSON object with NO markdown, NO code blocks, just raw JSON:
{\"likely_issue\": \"specific issue description\", \"confidence_percentage\": NUMBER, \"risk_level\": \"low|medium|high\", \"recommended_path\": \"diy|technician\"}

Be specific about the likely issue based on the reported problem and answers. For example, if problem is about keyboard, suggest keyboard-specific issues. If about battery, suggest battery issues, etc.";

            Log::info('Diagnosis results generation started', [
                'repair_id' => $repair->id,
                'diagnosis_count' => count($repair->diagnosis_results ?? []),
            ]);

            // Call the AI service to generate diagnosis
            $aiResponse = $gemini->diagnose($repair, $prompt);
            
            Log::debug('Diagnosis results received from AI', [
                'repair_id' => $repair->id,
                'response_length' => strlen($aiResponse),
            ]);

            // Clean and parse the response
            $cleanResponse = preg_replace('/^```json\s*/', '', $aiResponse);
            $cleanResponse = preg_replace('/^```\s*/', '', $cleanResponse);
            $cleanResponse = preg_replace('/\s*```$/', '', $cleanResponse);
            $cleanResponse = trim($cleanResponse);
            
            // Try to parse as JSON
            $result = json_decode($cleanResponse, true);
            
            // Validate response structure
            if (!is_array($result) || !isset($result['likely_issue']) || !isset($result['confidence_percentage'])) {
                Log::warning('Invalid diagnosis results format from AI - using fallback', [
                    'repair_id' => $repair->id,
                    'response_preview' => substr($aiResponse, 0, 200),
                ]);
                $this->generateFallbackDiagnosisResults($repair);
                return;
            }
            
            // Ensure values are in valid ranges
            $confidence = intval($result['confidence_percentage'] ?? 50);
            $confidence = max(0, min(100, $confidence)); // Clamp between 0-100
            
            $riskLevel = strtolower($result['risk_level'] ?? 'medium');
            if (!in_array($riskLevel, ['low', 'medium', 'high'])) {
                $riskLevel = 'medium';
            }
            
            $path = strtolower($result['recommended_path'] ?? 'diy');
            if (!in_array($path, ['diy', 'technician'])) {
                $path = 'diy';
            }

            $repair->update([
                'likely_issue' => $result['likely_issue'],
                'confidence_percentage' => $confidence,
                'risk_level' => $riskLevel,
                'recommended_path' => $path,
                'workflow_stage' => 'diagnosis_result',
            ]);

            Log::info('Diagnosis results successfully generated', [
                'repair_id' => $repair->id,
                'likely_issue' => $result['likely_issue'],
                'confidence' => $confidence,
                'risk_level' => $riskLevel,
                'path' => $path,
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating diagnosis results', [
                'repair_id' => $repair->id,
                'error' => $e->getMessage(),
            ]);
            
            // Fallback: Generate generic diagnosis based on problem description
            $this->generateFallbackDiagnosisResults($repair);
        }
    }

    /**
     * Fallback diagnosis if AI generation fails
     */
    private function generateFallbackDiagnosisResults(Repair $repair): void
    {
        // Try to infer issue from problem description keywords
        $problem = strtolower($repair->problem_description);
        
        $issues = [
            'keyboard' => [
                'issue' => 'Keyboard malfunction - key not responding',
                'confidence' => 60,
                'risk' => 'medium',
                'path' => 'diy',
            ],
            'battery' => [
                'issue' => 'Battery charging or capacity issue',
                'confidence' => 65,
                'risk' => 'low',
                'path' => 'diy',
            ],
            'screen' => [
                'issue' => 'Display or screen malfunction',
                'confidence' => 70,
                'risk' => 'high',
                'path' => 'technician',
            ],
            'fan' => [
                'issue' => 'Cooling system or fan malfunction',
                'confidence' => 60,
                'risk' => 'medium',
                'path' => 'diy',
            ],
            'power' => [
                'issue' => 'Power delivery or charging issue',
                'confidence' => 65,
                'risk' => 'low',
                'path' => 'diy',
            ],
            'heat' => [
                'issue' => 'Thermal management or overheating',
                'confidence' => 60,
                'risk' => 'medium',
                'path' => 'diy',
            ],
            'memory' => [
                'issue' => 'RAM or memory issue',
                'confidence' => 55,
                'risk' => 'low',
                'path' => 'diy',
            ],
        ];
        
        // Find matching issue
        $matched = null;
        foreach ($issues as $keyword => $config) {
            if (strpos($problem, $keyword) !== false) {
                $matched = $config;
                break;
            }
        }
        
        // Default fallback
        if (!$matched) {
            $matched = [
                'issue' => 'Hardware or software malfunction requiring diagnosis',
                'confidence' => 40,
                'risk' => 'medium',
                'path' => 'technician',
            ];
        }

        $repair->update([
            'likely_issue' => $matched['issue'],
            'confidence_percentage' => $matched['confidence'],
            'risk_level' => $matched['risk'],
            'recommended_path' => $matched['path'],
            'workflow_stage' => 'diagnosis_result',
        ]);
        
        Log::info('Generated fallback diagnosis for repair', [
            'repair_id' => $repair->id,
            'likely_issue' => $matched['issue'],
        ]);
    }

    /* =====================
     | REPAIR STEPS WORKFLOW
     ===================== */

    /**
     * Start DIY repair with step-by-step instructions
     */
    public function startRepair(Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Ensure status is active (not abandoned/completed)
        if ($repair->status === 'abandoned' || $repair->status === 'completed') {
            return redirect()->route('repairs.show', $repair)->with('error', 'Cannot start repair on ' . $repair->status . ' session.');
        }

        // Set to active if paused
        if ($repair->status === 'paused') {
            $repair->update(['status' => 'active']);
        }

        // Generate repair steps if not already stored
        if (empty($repair->repair_steps)) {
            $this->generateRepairSteps($repair);
        }

        // If resuming, keep current_step_index; if starting fresh, set to 0
        $currentStepIndex = $repair->current_step_index ?? 0;

        $repair->update([
            'workflow_stage' => 'repair_steps',
            'current_step' => $currentStepIndex,
            'last_activity' => now(),
        ]);

        return redirect()->route('repairs.repair-steps', $repair);
    }

    /**
     * Show current repair step
     */
    public function repairSteps(Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Cannot access repair steps if repair is completed/abandoned
        if ($repair->status === 'completed' || $repair->status === 'abandoned') {
            return redirect()->route('repairs.show', $repair);
        }

        // Update last activity
        $repair->updateLastActivity();

        // Update current step index for tracking
        $steps = $repair->repair_steps ?? [];
        $currentStep = $repair->current_step ?? 0;
        $repair->update(['current_step_index' => $currentStep]);

        if ($currentStep >= count($steps)) {
            return redirect()->route('repairs.summary', $repair);
        }

        $currentStepData = $steps[$currentStep];

        return view('repairs.repair-steps', compact('repair', 'steps', 'currentStep', 'currentStepData'));
    }

    /**
     * Move to next repair step
     */
    public function nextStep(Request $request, Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Ensure repair is active
        if ($repair->status !== 'active') {
            return redirect()->back()->with('error', 'Repair must be active to proceed.');
        }

        $steps = $repair->repair_steps ?? [];
        $currentStep = $repair->current_step ?? 0;

        // Move to next step
        $nextStep = $currentStep + 1;

        if ($nextStep >= count($steps)) {
            // All steps completed, go to summary
            $repair->update([
                'current_step' => $nextStep,
                'current_step_index' => $nextStep,
                'status' => 'completed',
                'completed_at' => now(),
                'last_activity' => now(),
                'workflow_stage' => 'summary',
            ]);
            return redirect()->route('repairs.summary', $repair);
        }

        $repair->update([
            'current_step' => $nextStep,
            'current_step_index' => $nextStep,
            'last_activity' => now(),
        ]);
        return redirect()->route('repairs.repair-steps', $repair);
    }

    /**
     * Show repair summary
     */
    public function summary(Repair $repair)
    {
        $this->authorizeRepair($repair);

        $repairSteps = $repair->repair_steps ?? [];

        return view('repairs.repair-summary', compact('repair', 'repairSteps'));
    }

    /**
     * Generate repair steps using AI based on diagnosed issue
     * 
     * STATELESS METHOD: This is only called ONCE per repair session when user
     * clicks "Start Repair". Uses the stateless Gemini method which guarantees
     * same input (diagnosed issue) → same output (repair steps).
     * 
     * @param Repair $repair
     * @return void
     */
    private function generateRepairSteps(Repair $repair): void
    {
        try {
            // Ensure we have a diagnosed issue to base steps on
            $likelyIssue = $repair->likely_issue ?? null;
            if (empty($likelyIssue)) {
                Log::warning('generateRepairSteps called without diagnosis', [
                    'repair_id' => $repair->id,
                ]);
                // Generate fallback if no diagnosis yet
                $steps = $this->generateFallbackRepairSteps($repair);
                $repair->update(['repair_steps' => $steps]);
                return;
            }

            Log::info('Generating repair steps for repair', [
                'repair_id' => $repair->id,
                'diagnosed_issue' => $likelyIssue,
            ]);

            // Use the STATELESS method for deterministic repair step generation
            $gemini = new GeminiService();
            $stepsJson = $gemini->generateRepairStepsStateless($repair, $likelyIssue);
            
            Log::debug('Repair steps JSON response received', [
                'repair_id' => $repair->id,
                'response_length' => strlen($stepsJson),
            ]);

            // Parse the JSON response
            $cleanedJson = $this->cleanJsonResponse($stepsJson);
            $steps = json_decode($cleanedJson, associative: true);
            
            // Validate response is an array
            if (!is_array($steps) || empty($steps)) {
                Log::warning('AI returned invalid repair steps format - using fallback', [
                    'repair_id' => $repair->id,
                    'response_preview' => substr($stepsJson, 0, 300),
                ]);
                $steps = $this->generateFallbackRepairSteps($repair);
            } else {
                // Validate each step has required fields and structure
                $validSteps = [];
                foreach ($steps as $index => $step) {
                    if ($this->validateRepairStep($step, $index, $repair->id)) {
                        $validSteps[] = $step;
                    }
                }
                
                if (empty($validSteps)) {
                    Log::warning('No valid repair steps after validation - using fallback', [
                        'repair_id' => $repair->id,
                        'attempted_steps' => count($steps),
                    ]);
                    $steps = $this->generateFallbackRepairSteps($repair);
                } else {
                    // Limit to 6 steps maximum
                    $steps = array_slice($validSteps, 0, 6);
                    Log::info('Repair steps validated successfully', [
                        'repair_id' => $repair->id,
                        'valid_step_count' => count($steps),
                        'attempted_step_count' => count($validSteps),
                    ]);
                }
            }
            
            $repair->update(['repair_steps' => $steps]);
            Log::info('Repair steps saved to database', [
                'repair_id' => $repair->id,
                'final_step_count' => count($steps),
                'issue' => $likelyIssue,
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating repair steps - using fallback', [
                'repair_id' => $repair->id,
                'error' => $e->getMessage(),
                'exception' => get_class($e),
            ]);
            
            // Use fallback steps when AI fails
            try {
                $steps = $this->generateFallbackRepairSteps($repair);
                $repair->update(['repair_steps' => $steps]);
                Log::info('Fallback repair steps saved', [
                    'repair_id' => $repair->id,
                    'step_count' => count($steps),
                ]);
            } catch (\Exception $fallbackError) {
                Log::error('Error generating fallback repair steps', [
                    'repair_id' => $repair->id,
                    'error' => $fallbackError->getMessage(),
                ]);
            }
        }
    }

    /**
     * Validate a single repair step for required fields and proper structure
     * 
     * Required fields: title, instruction, tools (array), estimated_time
     * Optional fields: risk_warning (can be null)
     * 
     * @param mixed $step The step to validate
     * @param int $index Step index (for logging)
     * @param int $repairId Repair ID (for logging)
     * @return bool True if valid, false otherwise
     */
    private function validateRepairStep(mixed $step, int $index, int $repairId): bool
    {
        // Must be an array or object convertible to array
        if (!is_array($step) && !is_object($step)) {
            Log::warning('Invalid repair step format - not array/object', [
                'repair_id' => $repairId,
                'step_index' => $index,
                'type' => gettype($step),
            ]);
            return false;
        }

        // Convert to array if object
        if (is_object($step)) {
            $step = (array) $step;
        }

        // Validate required fields
        if (!isset($step['title']) || empty(trim($step['title']))) {
            Log::warning('Invalid repair step - missing title', [
                'repair_id' => $repairId,
                'step_index' => $index,
            ]);
            return false;
        }

        if (!isset($step['instruction']) || empty(trim($step['instruction']))) {
            Log::warning('Invalid repair step - missing instruction', [
                'repair_id' => $repairId,
                'step_index' => $index,
                'title' => $step['title'] ?? 'unknown',
            ]);
            return false;
        }

        if (!isset($step['estimated_time']) || empty(trim($step['estimated_time']))) {
            Log::warning('Invalid repair step - missing estimated_time', [
                'repair_id' => $repairId,
                'step_index' => $index,
                'title' => $step['title'] ?? 'unknown',
            ]);
            return false;
        }

        // Validate tools is an array (can be empty)
        if (!isset($step['tools'])) {
            $step['tools'] = [];
        } elseif (!is_array($step['tools'])) {
            // Try to convert to array
            $step['tools'] = is_string($step['tools']) ? [$step['tools']] : [];
        }

        // Validate risk_warning (can be null or string)
        if (!isset($step['risk_warning'])) {
            $step['risk_warning'] = null;
        } elseif ($step['risk_warning'] !== null && !is_string($step['risk_warning'])) {
            Log::warning('Invalid repair step - risk_warning not string or null', [
                'repair_id' => $repairId,
                'step_index' => $index,
                'title' => $step['title'],
                'risk_type' => gettype($step['risk_warning']),
            ]);
            $step['risk_warning'] = null;
        }

        Log::debug('Repair step validated', [
            'repair_id' => $repairId,
            'step_index' => $index,
            'title' => $step['title'],
            'has_tools' => count($step['tools'] ?? []) > 0,
            'has_warning' => !empty($step['risk_warning']),
        ]);

        return true;
    }

    /**
     * Clean JSON response by removing markdown code fences
     * 
     * @param string $response Raw response from AI
     * @return string Cleaned JSON string
     */
    private function cleanJsonResponse(string $response): string
    {
        // Remove markdown code block markers
        $cleaned = preg_replace('/^```json\s*/i', '', $response);
        $cleaned = preg_replace('/^```\s*/i', '', $cleaned);
        $cleaned = preg_replace('/\s*```$/i', '', $cleaned);
        return trim($cleaned);
    }

    /**
     * Generate fallback repair steps based on likely issue
     */
    private function generateFallbackRepairSteps(Repair $repair): array
    {
        $likelyIssue = strtolower($repair->likely_issue ?? '');
        
        // Keyboard-related issues
        if (str_contains($likelyIssue, 'keyboard') || str_contains($likelyIssue, 'key')) {
            return [
                [
                    'title' => 'Power Off Device Safely',
                    'instruction' => "Completely shut down your device and unplug any external power sources. Wait 30 seconds to ensure all power is discharged.",
                    'tools' => [],
                    'estimated_time' => '3 mins',
                    'risk_warning' => 'Do not work on powered devices to avoid electrical hazards.',
                ],
                [
                    'title' => 'Remove the Keyboard (if removable)',
                    'instruction' => "Check if your keyboard is external. If internal, locate the keyboard connector underneath the device. Gently disconnect it by lifting the retention clip.",
                    'tools' => ['Plastic spudger tool'],
                    'estimated_time' => '5 mins',
                    'risk_warning' => 'Do not force the connector. Be gentle to avoid bending pins.',
                ],
                [
                    'title' => 'Clean Keyboard Contacts',
                    'instruction' => "Use a dry cloth or compressed air to remove dust and debris from keyboard contacts and the connection area. Gently brush away any particles.",
                    'tools' => ['Compressed air', 'Dry cloth', 'Soft brush'],
                    'estimated_time' => '5 mins',
                    'risk_warning' => null,
                ],
                [
                    'title' => 'Reconnect Keyboard',
                    'instruction' => "Carefully align the keyboard connector and insert it firmly until it clicks into place. Ensure the retention clip is fully secured.",
                    'tools' => [],
                    'estimated_time' => '3 mins',
                    'risk_warning' => 'Ensure the connector is fully inserted and locked in place.',
                ],
                [
                    'title' => 'Test Keyboard Functionality',
                    'instruction' => "Power on your device and test each key. Pay special attention to keys that were not working. Type a test message and verify all characters appear correctly.",
                    'tools' => [],
                    'estimated_time' => '5 mins',
                    'risk_warning' => 'If keys still do not respond after testing, the keyboard may need replacement.',
                ]
            ];
        }
        
        // Battery-related issues
        if (str_contains($likelyIssue, 'battery') || str_contains($likelyIssue, 'power') || str_contains($likelyIssue, 'charge')) {
            return [
                [
                    'title' => 'Prepare Your Workspace',
                    'instruction' => "Clear a clean, flat surface to work on. Ensure proper lighting and have all tools ready before starting.",
                    'tools' => ['Clean workspace', 'Good lighting'],
                    'estimated_time' => '5 mins',
                    'risk_warning' => null,
                ],
                [
                    'title' => 'Power Off Device Completely',
                    'instruction' => "Ensure the device is completely powered off. Wait 30 seconds before proceeding to ensure all power is removed.",
                    'tools' => [],
                    'estimated_time' => '3 mins',
                    'risk_warning' => 'Do not attempt to work on a powered device. Ensure all power is removed.',
                ],
                [
                    'title' => 'Access Battery Compartment',
                    'instruction' => "Locate the battery access panel or compartment. Remove any covers or panels blocking access. If sealed, use appropriate tools to gently pry open.",
                    'tools' => ['Plastic pry tool', 'Screwdriver (if needed)'],
                    'estimated_time' => '5 mins',
                    'risk_warning' => 'Avoid damaging the battery compartment. Do not use excessive force.',
                ],
                [
                    'title' => 'Clean Battery Contacts',
                    'instruction' => "Use a dry cloth or small brush to gently clean the battery contacts inside the device. Remove any corrosion, dust, or debris. Use a magnifying glass if needed.",
                    'tools' => ['Dry cloth', 'Small brush', 'Cotton swab'],
                    'estimated_time' => '5 mins',
                    'risk_warning' => 'Do not use liquids. Avoid touching contacts directly with bare fingers.',
                ],
                [
                    'title' => 'Reinstall Battery',
                    'instruction' => "Carefully reinsert the battery ensuring contacts are properly aligned. Close the compartment securely. Ensure no components are loose.",
                    'tools' => [],
                    'estimated_time' => '3 mins',
                    'risk_warning' => 'Ensure battery is fully inserted. Do not force it.',
                ],
                [
                    'title' => 'Test Power and Charging',
                    'instruction' => "Power on the device. Check if it powers on normally. Connect charger and verify charging indicator appears. Let charge for 2-3 minutes and observe battery percentage.",
                    'tools' => [],
                    'estimated_time' => '5 mins',
                    'risk_warning' => 'If device does not charge or shows unusual behavior, stop immediately.',
                ]
            ];
        }
        
        // Display/Screen issues
        if (str_contains($likelyIssue, 'display') || str_contains($likelyIssue, 'screen') || str_contains($likelyIssue, 'monitor')) {
            return [
                [
                    'title' => 'Power Down Completely',
                    'instruction' => "Shut down your device completely. If it has external display, unplug it from power as well. Wait 1 minute for capacitors to discharge.",
                    'tools' => [],
                    'estimated_time' => '3 mins',
                    'risk_warning' => 'Do not work on powered display systems to avoid electrical shock.',
                ],
                [
                    'title' => 'Check Display Connections',
                    'instruction' => "Inspect video cable connections (HDMI, DisplayPort, VGA, etc.). Ensure all connectors are fully seated. If internal display, check brightness controls first.",
                    'tools' => [],
                    'estimated_time' => '5 mins',
                    'risk_warning' => null,
                ],
                [
                    'title' => 'Clean Display Contacts',
                    'instruction' => "If external display, gently clean the connector pins with a dry cloth. Remove any dust or corrosion. Be very gentle to avoid damaging pins.",
                    'tools' => ['Dry cloth', 'Compressed air'],
                    'estimated_time' => '5 mins',
                    'risk_warning' => null,
                ],
                [
                    'title' => 'Reconnect and Secure Cables',
                    'instruction' => "Firmly reinsert all display cables. Ensure they are fully seated. If there are cable locks or clips, engage them. Leave no loose connections.",
                    'tools' => [],
                    'estimated_time' => '3 mins',
                    'risk_warning' => 'Ensure connections are very firm but do not use excessive force.',
                ],
                [
                    'title' => 'Test Display Functionality',
                    'instruction' => "Power on your device. Check if display shows image. Test full brightness range. If multiple displays, verify both work. Wait 30 seconds for startup.",
                    'tools' => [],
                    'estimated_time' => '5 mins',
                    'risk_warning' => 'If no image appears after 2 minutes, try alternative power or cables.',
                ]
            ];
        }
        
        // Fan/Cooling/Overheating issues
        if (str_contains($likelyIssue, 'fan') || str_contains($likelyIssue, 'cooling') || str_contains($likelyIssue, 'overheat') || str_contains($likelyIssue, 'thermal')) {
            return [
                [
                    'title' => 'Power Off and Cool Down',
                    'instruction' => "Shut down your device immediately. Allow it to cool for at least 5-10 minutes. Do not touch device as it may be very hot.",
                    'tools' => [],
                    'estimated_time' => '10 mins',
                    'risk_warning' => 'Device may be extremely hot. Risk of burn injury if touched immediately.',
                ],
                [
                    'title' => 'Access Cooling System',
                    'instruction' => "Locate cooling vents and fan access panels. Remove any covers or grilles blocking access to fans and vents. Check for visible dust buildup.",
                    'tools' => ['Screwdriver (if needed)', 'Plastic spudger'],
                    'estimated_time' => '5 mins',
                    'risk_warning' => null,
                ],
                [
                    'title' => 'Clean Air Vents and Fans',
                    'instruction' => "Use compressed air in short bursts to blow out dust from vents and fan blades. Work from inside outward. Use dry cloth to wipe accessible areas.",
                    'tools' => ['Compressed air', 'Dry cloth', 'Soft brush'],
                    'estimated_time' => '5 mins',
                    'risk_warning' => 'Do not spin fans by hand. Do not blow moisture into device.',
                ],
                [
                    'title' => 'Replace Thermal Paste (if applicable)',
                    'instruction' => "If comfortable doing so, remove CPU/GPU heatsinks. Clean off old thermal paste with isopropyl alcohol. Apply small amount of new thermal paste to processor.",
                    'tools' => ['Isopropyl alcohol', 'Thermal paste', 'Small spatula'],
                    'estimated_time' => '10 mins',
                    'risk_warning' => 'Only do this if you are experienced. Improper application can damage components.',
                ],
                [
                    'title' => 'Reassemble and Monitor Temperature',
                    'instruction' => "Reassemble all components and covers. Power on device and monitor temperature using software. Run for 10 minutes and check if temperatures improve significantly.",
                    'tools' => [],
                    'estimated_time' => '5 mins',
                    'risk_warning' => 'If temperatures remain high, stop use and seek professional help.',
                ]
            ];
        }
        
        // Default/generic issue
        return [
            [
                'title' => 'Assess the Problem',
                'instruction' => "Identify the exact symptoms of your device issue. Document when it started and what triggers it. This information helps understand the root cause.",
                'tools' => [],
                'estimated_time' => '5 mins',
                'risk_warning' => null,
            ],
            [
                'title' => 'Power Off Safely',
                'instruction' => "If the device is on, power it off completely. Wait 30 seconds. If device won't power off, disconnect power source or remove battery.",
                'tools' => [],
                'estimated_time' => '3 mins',
                'risk_warning' => 'Do not force power off repeatedly. This can cause data loss.',
            ],
            [
                'title' => 'Check for Loose Connections',
                'instruction' => "Inspect all visible connections (battery, power, internal cables). Gently reseat any loose connections. Ensure all components are properly seated.",
                'tools' => ['Plastic spudger tool'],
                'estimated_time' => '5 mins',
                'risk_warning' => null,
            ],
            [
                'title' => 'Clean External Ports',
                'instruction' => "Use compressed air to gently clean charging ports, USB ports, and other external connectors. Remove any visible dust or debris.",
                'tools' => ['Compressed air', 'Dry cloth'],
                'estimated_time' => '5 mins',
                'risk_warning' => null,
            ],
            [
                'title' => 'Test Basic Functions',
                'instruction' => "Power on the device. Verify it powers on normally. Check basic functions related to your issue. If it works, test for 5 minutes to ensure stability.",
                'tools' => [],
                'estimated_time' => '5 mins',
                'risk_warning' => 'If issue persists or worsens, stop and contact professional support.',
            ]
        ];
    }

    /* =====================
     | PAUSE REPAIR WORKFLOW
     ===================== */

    /**
     * Pause repair from diagnosis or repair steps (recoverable)
     */
    public function pauseRepair(Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Can only pause if active
        if ($repair->status !== 'active') {
            return redirect()->back()->with('error', 'Only active repairs can be paused.');
        }

        // Can only pause from diagnosis or repair_steps
        if (!in_array($repair->workflow_stage, ['diagnosis', 'repair_steps'])) {
            return redirect()->back()->with('error', 'Cannot pause from this workflow stage.');
        }

        $repair->update([
            'status' => 'paused',
            'last_activity' => now(),
        ]);

        return redirect()->route('repairs.index')
            ->with('info', 'Repair paused. You can resume from ' . ($repair->workflow_stage === 'diagnosis' ? 'diagnosis' : 'repair steps') . '.');
    }

    /* =====================
     | STOP/ABANDON REPAIR WORKFLOW
     ===================== */

    /**
     * End session from diagnosis result (completed)
     */
    public function endSession(Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Can only end from diagnosis_result
        if ($repair->workflow_stage !== 'diagnosis_result') {
            return redirect()->back()->with('error', 'Session can only be ended from diagnosis result page.');
        }

        // Store diagnosis summary and mark as completed
        $diagnosisSummary = [
            'issue' => $repair->likely_issue,
            'confidence' => $repair->confidence_percentage,
            'risk_level' => $repair->risk_level,
            'path' => $repair->recommended_path,
            'ended_at' => now(),
            'reason' => 'User chose not to proceed with repair',
        ];

        $repair->update([
            'status' => 'completed',
            'completed_at' => now(),
            'last_activity' => now(),
            'diagnosis_summary' => $diagnosisSummary,
            'workflow_stage' => 'summary',
        ]);

        return redirect()->route('repairs.summary', $repair)
            ->with('info', 'Diagnosis session ended. Repair marked as completed.');
    }

    /**
     * Stop repair from repair steps (abandoned)
     */
    public function stopRepair(Repair $repair)
    {
        $this->authorizeRepair($repair);

        // Can only stop from repair_steps
        if ($repair->workflow_stage !== 'repair_steps') {
            return redirect()->back()->with('error', 'Repair can only be stopped from repair steps.');
        }

        // Mark as abandoned - cannot be resumed
        $repair->update([
            'status' => 'abandoned',
            'last_activity' => now(),
        ]);

        return redirect()->route('repairs.index')
            ->with('warning', 'Repair session abandoned and marked as view-only.');
    }}