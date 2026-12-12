<?php

$comparison = [
    'name' => 'Appwrite',
    'summary' => 'Appwrite is an open source backend platform with databases, auth, storage, functions and messaging. Fusio focuses on building and managing APIs on top of your own databases and services.',
    'rows' => [
        'Type' => 'Backend as a service',
        'License' => 'BSD 3-Clause',
        'Built with' => 'PHP and other services in Docker',
        'API styles' => 'REST, GraphQL and realtime',
        'Data sources' => 'Built-in databases on PostgreSQL, MariaDB or MongoDB',
        'Custom logic' => 'Functions in many runtimes',
        'Access control' => 'Built-in auth with document and row level permissions',
        'Developer portal' => 'No portal for third party API consumers',
        'Monetization' => 'No built-in API monetization',
        'Client SDKs' => 'Client and server SDKs for many languages',
        'AI agents' => 'Official MCP server',
        'Hosting' => 'Appwrite cloud or self-hosted with Docker',
    ],
    'strengths' => [
        'Integrated auth, storage, messaging and realtime',
        'Many client SDKs for web and mobile apps',
        'Managed cloud available',
    ],
    'fusio' => [
        'Exposes existing databases instead of requiring data to live in the platform',
        'API products with developer portal, plans and generated SDKs for your own API',
    ],
    'chooseThem' => [
        'You build a new web or mobile app and need a full backend',
        'You need file storage, messaging or realtime',
        'You want SDKs for app clients immediately',
    ],
    'chooseFusio' => [
        'You already have data in an SQL database',
        'Your API is used by external developers',
        'You need OpenAPI based contracts and versioned schemas',
    ],
    'faq' => [
        'What is the main difference between Appwrite and Fusio?' => 'Appwrite provides a backend for your own apps, Fusio provides an API which you publish to others.',
        'Does Fusio include file storage?' => 'Fusio has no storage service of its own, it can connect to a filesystem connection and expose files through actions.',
    ],
    'sources' => [
        'Appwrite documentation' => 'https://appwrite.io/docs',
        'Appwrite on GitHub' => 'https://github.com/appwrite/appwrite',
    ],
    'related' => [
        'supabase',
        'firebase',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
