<?php

$comparison = [
    'name' => 'Laravel',
    'summary' => 'Laravel is a full stack PHP framework. Fusio is an API management platform. Laravel gives you more freedom, Fusio gives you API features which you would otherwise assemble yourself.',
    'rows' => [
        'Type' => 'PHP framework',
        'License' => 'MIT',
        'Built with' => 'PHP',
        'API styles' => 'Any, REST is common',
        'Data sources' => 'MySQL, MariaDB, PostgreSQL, SQLite, SQL Server through Eloquent',
        'Custom logic' => 'Full application code',
        'Access control' => 'Sanctum tokens, Passport for OAuth2, rate limiting middleware',
        'Developer portal' => 'Build it yourself',
        'Monetization' => 'Cashier for Stripe and Paddle subscriptions',
        'Client SDKs' => 'Generate from OpenAPI with external tools',
        'AI agents' => 'Official MCP and AI packages',
        'Hosting' => 'Any PHP host or Laravel cloud',
    ],
    'strengths' => [
        'Large ecosystem and community, easy to learn',
        'Builds complete web applications with frontend, queues and mail',
        'Full control over code and database models',
    ],
    'fusio' => [
        'Developer portal, quotas and SDK generation are included',
        'Database endpoints can be created without writing code',
    ],
    'chooseThem' => [
        'You build a web application which also has an API',
        'You want to write the logic in code with Eloquent',
        'You need many ready packages',
    ],
    'chooseFusio' => [
        'The API is the product and external developers consume it',
        'You want management features without assembling packages',
        'You also want to write logic in JavaScript, Python or Java',
    ],
    'faq' => [
        'Should I use Laravel or Fusio for a REST API?' => 'For an API which is part of a larger web application use Laravel. For a standalone API which needs developer onboarding and management Fusio saves work.',
        'Can Fusio work next to a Laravel application?' => 'Yes. Fusio can connect to the same database or proxy the Laravel API.',
    ],
    'sources' => [
        'Laravel documentation' => 'https://laravel.com/docs',
        'Laravel Passport' => 'https://laravel.com/docs/13.x/passport',
    ],
    'related' => [
        'symfony',
        'api-platform',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
