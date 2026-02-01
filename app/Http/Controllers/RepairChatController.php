<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repair;
use App\Models\RepairMessage;
use Illuminate\Support\Facades\Http;

class RepairChatController extends Controller
{
    public function send(Request $request, Repair $repair)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        // 1. Save user message
        RepairMessage::create([
            'repair_id' => $repair->id,
            'role' => 'user',
            'content' => $request->message
        ]);

        // 2. Build conversation history
        $messages = RepairMessage::where('repair_id', $repair->id)
            ->orderBy('created_at')
            ->get()
            ->map(function ($msg) {
                return [
                    'role' => $msg->role === 'user' ? 'user' : 'model',
                    'parts' => [['text' => $msg->content]]
                ];
            })
            ->toArray();

        // 3. System prompt (THIS IS YOUR INTELLIGENCE)
        array_unshift($messages, [
            'role' => 'user',
            'parts' => [[
                'text' =>
"You're SAIERA, an AI electronics repair assistant.
Device: Laptop only.
Your task:
- Diagnose faulty components
- Decide repairable or technician required
- Give step-by-step safe repair instructions
- Ask confirmation after each step
- If dangerous or complex, STOP and advise technician"
            ]]
        ]);

        // 4. Call Gemini
        $response = Http::post(
            'https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash:generateContent?key=' . config('services.gemini.key'),
            [
                'contents' => $messages
            ]
        );

        $aiReply = $response['candidates'][0]['content']['parts'][0]['text'] ?? 'Unable to respond.';

        // 5. Save AI reply
        RepairMessage::create([
            'repair_id' => $repair->id,
            'role' => 'ai',
            'content' => $aiReply
        ]);

        return response()->json([
            'reply' => $aiReply
        ]);
    }
}
