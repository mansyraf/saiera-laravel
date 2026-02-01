<?php

namespace App\AI;

class PromptEngine
{
    public static function buildDiagnosisPrompt($symptoms, $imageSummary = null)
    {
        $basePrompt = "
You are SAIERA, an AI-powered laptop repair diagnostic assistant.

Rules:
- Device type: Laptop only
- Do NOT assume missing details
- Do NOT provide disassembly or electrical repair instructions
- Focus on diagnosis and repair feasibility only

Output format:

Diagnosis Summary:
- Faulty Component(s):
- Possible Cause:
- Repairability: (Repairable / Technician Required)
- Recommended Action:
- Urgency Level: (Low / Medium / High)
";

        $input = "User-reported symptoms:\n{$symptoms}\n";

        if ($imageSummary) {
            $input .= "\nImage analysis summary:\n{$imageSummary}\n";
        }

        return $basePrompt . "\n" . $input;
    }
}
