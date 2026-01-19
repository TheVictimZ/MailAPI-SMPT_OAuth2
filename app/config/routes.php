<?php
/**
 * Application Routes
 */

return [
    // Authentication routes
    'GET' => [
        '/' => ['AuthController', 'showLogin'],
        '/login' => ['AuthController', 'showLogin'],
        '/register' => ['AuthController', 'showRegister'],
        '/logout' => ['AuthController', 'logout'],
        '/forgot-password' => ['AuthController', 'showForgotPassword'],
        
        // OAuth callbacks
        '/auth/google/callback' => ['AuthController', 'googleCallback'],
        '/auth/microsoft/callback' => ['AuthController', 'microsoftCallback'],
        
        // Dashboard
        '/dashboard' => ['DashboardController', 'index'],
        '/dashboard/stats' => ['DashboardController', 'getStats'],
        
        // Mail Providers
        '/mail' => ['MailController', 'index'],
        '/mail/create' => ['MailController', 'create'],
        '/mail/edit/{id}' => ['MailController', 'edit'],
        '/mail/inbox/{id}' => ['MailController', 'inbox'],
        '/mail/connect/gmail' => ['MailController', 'connectGmail'],
        '/mail/connect/outlook' => ['MailController', 'connectOutlook'],
        
        // Templates
        '/templates' => ['TemplateController', 'index'],
        '/templates/create' => ['TemplateController', 'create'],
        '/templates/edit/{id}' => ['TemplateController', 'edit'],
        '/templates/preview/{id}' => ['TemplateController', 'preview'],
        
        // Contacts
        '/contacts' => ['ContactController', 'index'],
        '/contacts/create' => ['ContactController', 'create'],
        '/contacts/edit/{id}' => ['ContactController', 'edit'],
        '/contacts/export' => ['ContactController', 'export'],
        
        // API Management
        '/api-keys' => ['ApiKeyController', 'index'],
        '/api-keys/create' => ['ApiKeyController', 'create'],
        
        // API Documentation
        '/docs' => ['ApiDocsController', 'index'],
        '/docs/authentication' => ['ApiDocsController', 'authentication'],
        '/docs/endpoints' => ['ApiDocsController', 'endpoints'],
        
        // Tester
        '/tester' => ['TesterController', 'index'],
        
        // Settings
        '/settings' => ['SettingsController', 'index'],
        '/settings/profile' => ['SettingsController', 'profile'],
        '/settings/password' => ['SettingsController', 'password'],
        '/settings/providers' => ['SettingsController', 'providers'],
    ],
    
    'POST' => [
        '/login' => ['AuthController', 'login'],
        '/register' => ['AuthController', 'register'],
        '/forgot-password' => ['AuthController', 'forgotPassword'],
        
        // Mail Providers
        '/mail/store' => ['MailController', 'store'],
        '/mail/update/{id}' => ['MailController', 'update'],
        '/mail/delete/{id}' => ['MailController', 'delete'],
        '/mail/send' => ['MailController', 'send'],
        '/mail/verify/{id}' => ['MailController', 'verify'],
        
        // Templates
        '/templates/store' => ['TemplateController', 'store'],
        '/templates/update/{id}' => ['TemplateController', 'update'],
        '/templates/delete/{id}' => ['TemplateController', 'delete'],
        
        // Contacts
        '/contacts/store' => ['ContactController', 'store'],
        '/contacts/update/{id}' => ['ContactController', 'update'],
        '/contacts/delete/{id}' => ['ContactController', 'delete'],
        '/contacts/import' => ['ContactController', 'import'],
        
        // API Keys
        '/api-keys/store' => ['ApiKeyController', 'store'],
        '/api-keys/delete/{id}' => ['ApiKeyController', 'delete'],
        '/api-keys/regenerate/{id}' => ['ApiKeyController', 'regenerate'],
        
        // Tester
        '/tester/send' => ['TesterController', 'send'],
        
        // Settings
        '/settings/profile' => ['SettingsController', 'updateProfile'],
        '/settings/password' => ['SettingsController', 'updatePassword'],
    ],
    
    // API Routes (require API key authentication)
    'API' => [
        'POST' => [
            '/api/v1/send' => ['ApiController', 'send'],
            '/api/v1/bulk-send' => ['ApiController', 'bulkSend'],
        ],
        'GET' => [
            '/api/v1/status/{id}' => ['ApiController', 'status'],
            '/api/v1/templates' => ['ApiController', 'templates'],
            '/api/v1/logs' => ['ApiController', 'logs'],
        ],
    ],
];
