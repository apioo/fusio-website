<?php

$comparison = [
    'name' => 'WSO2',
    'summary' => 'WSO2 API Manager is a full lifecycle API management suite aimed at larger organizations. Fusio covers a smaller scope with less to operate and lets you implement the API inside the platform.',
    'rows' => [
        'Type' => 'API management suite',
        'License' => 'Apache 2.0 source code, commercial subscriptions for support and updates',
        'Built with' => 'Java',
        'API styles' => 'REST, GraphQL, SOAP, WebSocket and event APIs',
        'Data sources' => 'Backend services, integration through WSO2 products',
        'Custom logic' => 'Mediation policies, Java extensions',
        'Access control' => 'OAuth2, OpenID Connect, external key managers, throttling',
        'Developer portal' => 'Included, with subscriptions and MCP hub',
        'Monetization' => 'Included, business plans with Stripe integration',
        'Client SDKs' => 'SDK download in the developer portal',
        'AI agents' => 'AI gateway, turns REST APIs into MCP servers',
        'Hosting' => 'Self-hosted or WSO2 cloud',
    ],
    'strengths' => [
        'Very broad governance and lifecycle features',
        'Handles SOAP, streaming and event APIs',
        'Mature key manager, federation and enterprise support',
    ],
    'fusio' => [
        'Lightweight single PHP application which is easy to run',
        'Endpoints can be created directly from databases without a separate integration product',
    ],
    'chooseThem' => [
        'You are a large organization with formal governance requirements',
        'You need to manage SOAP, WebSocket or event based APIs',
        'You need vendor support and federation with existing identity systems',
    ],
    'chooseFusio' => [
        'You are a small or medium team and want low operational overhead',
        'You need to build new REST endpoints, not only govern existing ones',
        'You prefer PHP, JavaScript or Python over the Java ecosystem',
    ],
    'faq' => [
        'What is the main difference between Fusio and WSO2?' => 'Scope. WSO2 is a large suite to govern APIs across an organization, Fusio is a compact platform to build and publish APIs.',
        'Does WSO2 support monetization?' => 'Yes, WSO2 API Manager offers business plans with a Stripe integration. Fusio offers plans and points which are also paid through Stripe.',
    ],
    'sources' => [
        'WSO2 API Manager documentation' => 'https://apim.docs.wso2.com/en/latest/',
        'WSO2 on GitHub' => 'https://github.com/wso2/product-apim',
    ],
    'related' => [
        'kong',
        'tyk',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
