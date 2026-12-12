<?php

$comparison = [
    'name' => 'PostgREST',
    'summary' => 'PostgREST turns a PostgreSQL schema into a REST API. Fusio can also generate APIs from databases, but adds a management layer and lets you change every endpoint. PostgREST is smaller and faster, Fusio covers more of the API lifecycle.',
    'rows' => [
        'Type' => 'Server which exposes a database as REST API',
        'License' => 'MIT',
        'Built with' => 'Haskell',
        'API styles' => 'REST with OpenAPI description',
        'Data sources' => 'PostgreSQL',
        'Custom logic' => 'SQL and database functions',
        'Access control' => 'JWT with PostgreSQL roles and row level security',
        'Developer portal' => 'Not included',
        'Monetization' => 'Not included',
        'Client SDKs' => 'Community client libraries',
        'AI agents' => 'No built-in MCP server',
        'Hosting' => 'Single binary or Docker, self-hosted',
    ],
    'strengths' => [
        'Very low overhead and simple to operate',
        'API follows the database schema without generation steps',
        'Powerful filtering and row level security from PostgreSQL',
    ],
    'fusio' => [
        'Supports MySQL, MariaDB, SQL Server and Oracle besides PostgreSQL',
        'Custom logic outside the database, developer portal and monetization',
    ],
    'chooseThem' => [
        'You use PostgreSQL and keep your logic in the database',
        'You want the smallest possible layer with high performance',
        'You do not need a developer portal or plans',
    ],
    'chooseFusio' => [
        'You use another database or several of them',
        'You need to call other services or run code in PHP, JavaScript or Python',
        'You publish the API to external developers',
    ],
    'faq' => [
        'Is Fusio faster than PostgREST?' => 'No. PostgREST is a thin, compiled layer and has much less overhead. Fusio does more per request, i.e. logging, scopes and rate limits.',
        'Can Fusio generate CRUD endpoints like PostgREST?' => 'Yes, Fusio includes a generator for database tables, and Fusio Grid does this with a single command.',
    ],
    'sources' => [
        'PostgREST documentation' => 'https://postgrest.org',
        'PostgREST on GitHub' => 'https://github.com/PostgREST/postgrest',
    ],
    'related' => [
        'hasura',
        'supabase',
        'dreamfactory',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
