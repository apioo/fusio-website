<?php

$comparison = [
    'name' => 'Symfony',
    'summary' => 'Symfony is a PHP framework, Fusio is a ready application built with PHP which uses Symfony components. The question is whether you want to build the API infrastructure yourself or use an existing platform.',
    'rows' => [
        'Type' => 'PHP framework',
        'License' => 'MIT',
        'Built with' => 'PHP',
        'API styles' => 'Any, depending on your code and bundles',
        'Data sources' => 'Any, commonly through Doctrine',
        'Custom logic' => 'Full application code',
        'Access control' => 'Security component, OAuth2 through bundles',
        'Developer portal' => 'Build it yourself',
        'Monetization' => 'Build it yourself',
        'Client SDKs' => 'Generate from OpenAPI with external tools',
        'AI agents' => 'Symfony AI and MCP bundle',
        'Hosting' => 'Any PHP host',
    ],
    'strengths' => [
        'Complete freedom over architecture and code',
        'Stable releases, extensive documentation and a large community',
        'Suited for any kind of application, not only APIs',
    ],
    'fusio' => [
        'OAuth2, rate limits, documentation and developer portal work without writing code',
        'Endpoints can be configured in the UI or deployed as configuration',
    ],
    'chooseThem' => [
        'Your application has complex domain logic or a web frontend',
        'You want full control over every layer',
        'Your team already works with Symfony',
    ],
    'chooseFusio' => [
        'You mainly need an API with standard management features',
        'You do not want to maintain auth and portal code',
        'Fixed concepts like operations and actions fit your use case',
    ],
    'faq' => [
        'Is Fusio built on Symfony?' => 'Fusio uses several Symfony components, i.e. for the console and dependency injection, together with the PSX framework.',
        'Can I use Fusio like a framework?' => 'Yes, the Fusio Framework starter keeps configuration and PHP code in your repository.',
    ],
    'sources' => [
        'Symfony documentation' => 'https://symfony.com/doc/current/index.html',
        'Fusio on GitHub' => 'https://github.com/apioo/fusio',
    ],
    'related' => [
        'laravel',
        'api-platform',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
