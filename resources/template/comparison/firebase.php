<?php

$comparison = [
    'name' => 'Firebase',
    'summary' => 'Firebase is a proprietary application platform by Google for web and mobile apps. Fusio is a self-hosted platform to build and publish your own REST API. Firebase targets app clients, Fusio targets API consumers.',
    'rows' => [
        'Type' => 'Backend as a service',
        'License' => 'Proprietary Google service',
        'Built with' => 'Managed Google Cloud services',
        'API styles' => 'Client SDKs and REST, GraphQL based SQL Connect',
        'Data sources' => 'Firestore, Realtime Database, PostgreSQL via SQL Connect',
        'Custom logic' => 'Cloud Functions in JavaScript, TypeScript or Python',
        'Access control' => 'Firebase Authentication and Security Rules',
        'Developer portal' => 'No portal for third party API consumers',
        'Monetization' => 'No built-in API monetization',
        'Client SDKs' => 'Client SDKs for web and mobile platforms',
        'AI agents' => 'AI Logic SDKs and Firebase MCP server',
        'Hosting' => 'Google Cloud only, local emulators for development',
    ],
    'strengths' => [
        'No servers to operate, scales automatically',
        'Realtime synchronization and offline support in the client SDKs',
        'Authentication, hosting, push messaging and analytics in one place',
    ],
    'fusio' => [
        'Open source and runs on any server, on-premise or in any cloud',
        'Standard REST API with OpenAPI which any HTTP client can use',
    ],
    'chooseThem' => [
        'You build a mobile or web app and want no infrastructure',
        'You need realtime sync or offline support',
        'You already use Google Cloud',
    ],
    'chooseFusio' => [
        'You must control where data is stored',
        'You want to offer an API to third party developers',
        'You want to use an existing SQL database without moving it',
    ],
    'faq' => [
        'Can I self-host Firebase?' => 'No. Firebase is a Google Cloud service, the emulator suite is meant for development. Fusio can be self-hosted.',
        'Does Fusio offer realtime updates like Firebase?' => 'No. Fusio provides request based APIs and webhooks, it has no built-in realtime synchronization.',
    ],
    'sources' => [
        'Firebase documentation' => 'https://firebase.google.com/docs',
        'Firebase pricing' => 'https://firebase.google.com/pricing',
    ],
    'related' => [
        'supabase',
        'appwrite',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
