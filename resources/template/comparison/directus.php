<?php

$comparison = [
    'name' => 'Directus',
    'summary' => 'Directus adds a data studio and instant REST and GraphQL APIs to an SQL database. Fusio builds managed APIs for external consumers. Directus is stronger for working with data, Fusio for publishing an API.',
    'rows' => [
        'Type' => 'Data platform and headless CMS',
        'License' => 'Source available (MSCL) since version 12, limits without a license',
        'Built with' => 'Node.js and Vue',
        'API styles' => 'REST, GraphQL and realtime',
        'Data sources' => 'PostgreSQL, MySQL, MariaDB, SQLite, SQL Server, Oracle and others',
        'Custom logic' => 'Flows and extensions in JavaScript or TypeScript',
        'Access control' => 'Roles and policies with item and field permissions, limits by license',
        'Developer portal' => 'Not included',
        'Monetization' => 'Not included',
        'Client SDKs' => 'JavaScript and TypeScript SDK',
        'AI agents' => 'Built-in MCP server',
        'Hosting' => 'Self-hosted or Directus cloud',
    ],
    'strengths' => [
        'Polished data studio for non technical users',
        'APIs follow the database schema automatically',
        'Detailed item and field level permissions',
    ],
    'fusio' => [
        'Open source under Apache 2.0 without revenue or seat limits',
        'Developer portal, plans and SDK generation for API consumers',
    ],
    'chooseThem' => [
        'People need to browse and edit data in a UI',
        'You want instant REST and GraphQL on your database',
        'The license terms fit your organization',
    ],
    'chooseFusio' => [
        'You need an open source license',
        'You publish a designed API to third party developers',
        'You want to combine databases with other services',
    ],
    'faq' => [
        'Is Directus open source?' => 'Since version 12 Directus uses the Monospace Sustainable Core License, a source available license which converts to GPLv3 after four years. Check the current terms for your organization.',
        'Does Fusio have a data studio?' => 'No. The Fusio backend manages the API, it offers only basic access to database rows and is not made for content editors.',
    ],
    'sources' => [
        'Directus licensing' => 'https://directus.com/docs/licensing/overview',
        'Directus on GitHub' => 'https://github.com/directus/directus',
    ],
    'related' => [
        'strapi',
        'ghost',
        'dreamfactory',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
