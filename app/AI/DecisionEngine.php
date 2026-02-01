<?php

namespace App\AI;

class DecisionEngine
{
    public static function evaluate($aiResponseText)
    {
        if (str_contains($aiResponseText, 'Technician Required')) {
            return [
                'repairable' => false,
                'action' => 'technician'
            ];
        }

        if (str_contains($aiResponseText, 'Repairable')) {
            return [
                'repairable' => true,
                'action' => 'repair_session'
            ];
        }

        return [
            'repairable' => false,
            'action' => 'need_more_info'
        ];
    }
}
