<?php

$comparison = [
    'name' => 'Supabase',
    'summary' => 'Supabase is an open source backend as a service built around PostgreSQL. Fusio is an API management platform which sits in front of databases and services. Supabase is centered on app development, Fusio on publishing an API.',
    'rows' => [
        'Type' => 'Backend as a service',
        'License' => 'Apache 2.0',
        'Built with' => 'PostgreSQL with services in TypeScript, Go and Elixir',
        'API styles' => 'REST, GraphQL and realtime subscriptions',
        'Data sources' => 'PostgreSQL, other sources through foreign data wrappers',
        'Custom logic' => 'Edge Functions in TypeScript and database functions',
        'Access control' => 'Built-in Auth and PostgreSQL row level security',
        'Developer portal' => 'No portal for third party API consumers',
        'Monetization' => 'No built-in API monetization',
        'Client SDKs' => 'Official and community client libraries',
        'AI agents' => 'Official MCP server and vector search',
        'Hosting' => 'Supabase cloud or self-hosted with Docker',
    ],
    'strengths' => [
        'Complete backend with database, auth, storage and realtime',
        'Fine grained row level security',
        'Large community and a managed cloud',
    ],
    'fusio' => [
        'Works with MySQL, SQL Server, Oracle or existing services, not only PostgreSQL',
        'Developer portal with plans for external API consumers',
    ],
    'chooseThem' => [
        'You start a new app and are happy with PostgreSQL',
        'Your frontend should talk to the database securely',
        'You need realtime, file storage and user auth out of the box',
    ],
    'chooseFusio' => [
        'You want to publish a designed API and keep the database private',
        'You combine several databases and services',
        'You need developer onboarding, plans and rate limits',
    ],
    'faq' => [
        'Is Supabase or Fusio easier to self-host?' => 'Fusio is a PHP application with a database. Self-hosted Supabase runs a set of containers, unused services can be removed.',
        'Can Fusio be used with Supabase?' => 'Yes. Fusio can connect to the PostgreSQL database of a Supabase project and publish selected data as a managed API.',
    ],
    'sources' => [
        'Supabase on GitHub' => 'https://github.com/supabase/supabase',
        'Supabase self-hosting guide' => 'https://supabase.com/docs/guides/self-hosting/docker',
    ],
    'related' => [
        'firebase',
        'appwrite',
        'postgrest',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
