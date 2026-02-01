<?php

return [
    'api_key' => env('GEMINI_API_KEY'),
    'text_url' => 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent',
    'vision_url' => 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro-vision:generateContent',
];
