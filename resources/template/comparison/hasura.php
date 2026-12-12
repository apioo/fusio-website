<?php

$comparison = [
    'name' => 'Hasura',
    'summary' => 'Hasura is a GraphQL engine which generates an API across databases. Fusio is a REST centered API management platform. The main question is whether your consumers want GraphQL or a managed REST API.',
    'rows' => [
        'Type' => 'GraphQL API engine',
        'License' => 'Apache 2.0 engine core, several components and editions are commercial',
        'Built with' => 'Haskell (v2) and Rust (v3)',
        'API styles' => 'GraphQL, REST endpoints for saved queries in v2',
        'Data sources' => 'PostgreSQL, SQL Server, MongoDB and more through connectors',
        'Custom logic' => 'Actions, remote schemas and connectors',
        'Access control' => 'Role based permissions down to rows and columns',
        'Developer portal' => 'Not included',
        'Monetization' => 'Not included',
        'Client SDKs' => 'Any GraphQL client and code generators',
        'AI agents' => 'PromptQL as separate AI product',
        'Hosting' => 'Self-hosted or Hasura cloud, private DDN needs a license',
    ],
    'strengths' => [
        'Instant GraphQL with joins across data sources',
        'Fine grained row and column permissions',
        'Realtime subscriptions',
    ],
    'fusio' => [
        'REST first with OpenAPI, developer portal and plans',
        'All features are part of one Apache 2.0 edition',
    ],
    'chooseThem' => [
        'Your clients want GraphQL and flexible queries',
        'You need row and column level permissions',
        'You need subscriptions or data federation',
    ],
    'chooseFusio' => [
        'Your consumers expect a classic REST API',
        'You want to control every endpoint and its schema',
        'You need self-service registration, quotas and billing',
    ],
    'faq' => [
        'Does Fusio support GraphQL?' => 'Fusio provides a GraphQL endpoint for its read (GET) operations, but it is not a full GraphQL engine like Hasura with mutations, subscriptions or cross database queries.',
        'Is Hasura open source?' => 'The engine core is Apache 2.0 licensed, parts of the Hasura DDN tooling and enterprise features are proprietary.',
    ],
    'sources' => [
        'Hasura on GitHub' => 'https://github.com/hasura/graphql-engine',
        'Hasura documentation' => 'https://hasura.io/docs',
    ],
    'related' => [
        'postgrest',
        'supabase',
        'dreamfactory',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
