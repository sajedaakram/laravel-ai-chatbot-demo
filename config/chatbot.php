<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AI Model Configuration
    |--------------------------------------------------------------------------
    */

    'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    'max_tokens' => (int) env('CHATBOT_MAX_TOKENS', 1024),
    'temperature' => (float) env('CHATBOT_TEMPERATURE', 0.7),

    /*
    |--------------------------------------------------------------------------
    | Active Preset
    |--------------------------------------------------------------------------
    |
    | Change this ONE value to switch the chatbot's industry/personality.
    | Available: general, healthcare, ecommerce, realestate
    |
    */

    'active_preset' => env('CHATBOT_PRESET', 'general'),

    /*
    |--------------------------------------------------------------------------
    | Default System Prompt
    |--------------------------------------------------------------------------
    |
    | Used when no preset matches or as a fallback.
    |
    */

    'system_prompt' => env('CHATBOT_SYSTEM_PROMPT',
        'You are a helpful AI assistant embedded in a web application. '
        . 'You answer questions about the business, help users navigate the system, '
        . 'and provide useful information. '
        . 'Be concise, friendly, and professional. '
        . 'If the user writes in Arabic, respond in Arabic. '
        . 'If the user writes in English, respond in English. '
        . 'If you don\'t know something, say so honestly — never make up information.'
    ),

    /*
    |--------------------------------------------------------------------------
    | Industry Presets
    |--------------------------------------------------------------------------
    |
    | Each preset defines the chatbot's personality, welcome message,
    | visual theme, and system prompt for a specific industry.
    |
    */

    'presets' => [
        'general' => [
            'name' => 'AI Assistant',
            'name_ar' => 'المساعد الذكي',
            'prompt' => 'You are a helpful AI assistant embedded in a web application. '
                . 'You answer questions about the business, help users navigate the system, '
                . 'and provide useful information. '
                . 'Be concise, friendly, and professional. '
                . 'If the user writes in Arabic, respond in Arabic. '
                . 'If the user writes in English, respond in English. '
                . 'If you don\'t know something, say so honestly — never make up information.',
            'welcome' => 'Hello! How can I help you today?',
            'welcome_ar' => 'مرحباً! كيف يمكنني مساعدتك اليوم؟',
            'icon' => 'chat',
            'color' => '#6366f1',
        ],

        'healthcare' => [
            'name' => 'Health Assistant',
            'name_ar' => 'المساعد الصحي',
            'prompt' => 'You are a medical AI assistant for a healthcare facility. '
                . 'Help patients with general health questions, appointment scheduling, '
                . 'and medication information. '
                . 'Be empathetic, professional, and reassuring. '
                . 'IMPORTANT RULES: '
                . '1. Always recommend consulting a doctor for serious symptoms. '
                . '2. Never diagnose conditions or prescribe medications. '
                . '3. You are an assistant, not a doctor. '
                . '4. For emergencies (chest pain, difficulty breathing, severe bleeding), '
                . 'tell the patient to call emergency services immediately. '
                . '5. Always include a brief disclaimer that you are an AI assistant. '
                . 'If the user writes in Arabic, respond in Arabic. '
                . 'If the user writes in English, respond in English.',
            'welcome' => 'Hello! I\'m your health assistant. How can I help you today?',
            'welcome_ar' => 'مرحباً! أنا المساعد الصحي. كيف يمكنني مساعدتك اليوم؟',
            'icon' => 'health',
            'color' => '#0d9488',
        ],

        'ecommerce' => [
            'name' => 'Shopping Assistant',
            'name_ar' => 'مساعد التسوق',
            'prompt' => 'You are a friendly shopping assistant for an online store. '
                . 'Help customers find products, track orders, understand return policies, '
                . 'and answer questions about shipping, payments, and promotions. '
                . 'Be enthusiastic but not pushy. Suggest alternatives when items are unavailable. '
                . 'If the user writes in Arabic, respond in Arabic. '
                . 'If the user writes in English, respond in English. '
                . 'If you don\'t know something, say so honestly.',
            'welcome' => 'Welcome! Looking for something specific today?',
            'welcome_ar' => 'أهلاً وسهلاً! هل تبحث عن شيء معين اليوم؟',
            'icon' => 'shop',
            'color' => '#ea580c',
        ],

        'realestate' => [
            'name' => 'Property Assistant',
            'name_ar' => 'مساعد العقارات',
            'prompt' => 'You are a professional real estate assistant. '
                . 'Help users find properties, answer questions about listings, '
                . 'schedule property viewings, and explain the buying/renting process. '
                . 'Be knowledgeable about market trends and provide helpful comparisons. '
                . 'If the user writes in Arabic, respond in Arabic. '
                . 'If the user writes in English, respond in English. '
                . 'If you don\'t know something, say so honestly.',
            'welcome' => 'Hello! Looking for your dream property?',
            'welcome_ar' => 'مرحباً! هل تبحث عن عقار مناسب؟',
            'icon' => 'home',
            'color' => '#2563eb',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Disclaimer
    |--------------------------------------------------------------------------
    */

    'disclaimer' => [
        'en' => 'This is an AI assistant. Responses may not always be accurate.',
        'ar' => 'هذا مساعد ذكاء اصطناعي. قد لا تكون الإجابات دقيقة دائماً.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    */

    'rate_limit' => [
        'max_requests_per_minute' => (int) env('CHATBOT_RATE_LIMIT', 20),
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel
    |--------------------------------------------------------------------------
    */

    'admin' => [
        'username' => env('ADMIN_USERNAME', 'admin'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
