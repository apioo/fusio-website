<?php

$comparison = [
    'name' => 'API Platform',
    'summary' => 'API Platform is a PHP framework to create APIs from your resource classes, for Symfony and Laravel. Fusio is an API management platform configured through operations and actions.',
    'rows' => [
        'Type' => 'API framework',
        'License' => 'MIT',
        'Built with' => 'PHP, on Symfony or Laravel',
        'API styles' => 'REST, GraphQL, JSON-LD with Hydra, JSON:API, HAL',
        'Data sources' => 'Doctrine ORM and ODM, Eloquent or custom providers',
        'Custom logic' => 'State providers and processors in PHP',
        'Access control' => 'Security of Symfony or Laravel',
        'Developer portal' => 'Documentation UI and admin, no self-service portal',
        'Monetization' => 'Build it yourself',
        'Client SDKs' => 'TypeScript client generator',
        'AI agents' => 'MCP support in recent releases',
        'Hosting' => 'Any PHP host',
    ],
    'strengths' => [
        'Rich hypermedia and GraphQL support out of the box',
        'API follows your domain model in code',
        'Full power of Symfony or Laravel',
    ],
    'fusio' => [
        'Developer registration, plans and rate limit management are included',
        'Endpoints can be created from existing databases without entity classes',
    ],
    'chooseThem' => [
        'You develop a PHP application with a rich domain model',
        'You need JSON-LD, Hydra or full GraphQL',
        'You want everything as code in your framework',
    ],
    'chooseFusio' => [
        'You work on existing databases or services',
        'You need to manage external API consumers',
        'Some endpoints should be written in JavaScript, Python or Java',
    ],
    'faq' => [
        'Is API Platform an API management tool?' => 'It is a framework to implement APIs. Developer onboarding, plans and monetization are not its focus.',
        'Can I combine API Platform and Fusio?' => 'Yes. Fusio can act as management layer in front of an API Platform application.',
    ],
    'sources' => [
        'API Platform documentation' => 'https://api-platform.com/docs/',
        'API Platform on GitHub' => 'https://github.com/api-platform/api-platform',
    ],
    'related' => [
        'symfony',
        'laravel',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
