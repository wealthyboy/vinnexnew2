<?php

return [
    'enabled' => env('VINNEX_EDITOR_ENABLED', false),
    'storage' => storage_path('app/vinnex-editor'),
    'users_file' => env('VINNEX_EDITOR_USERS_FILE', storage_path('app/vinnex-editor/users.json')),
    'agent_token' => env('VINNEX_EDITOR_AGENT_TOKEN'),
    'agent_env' => env('VINNEX_EDITOR_AGENT_ENV', '/home/forge/ai-agent/config/.env'),
    'agent_port' => env('VINNEX_EDITOR_AGENT_PORT', 8787),
];
