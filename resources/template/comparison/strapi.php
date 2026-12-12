<?php

$comparison = [
    'name' => 'Strapi',
    'summary' => 'Strapi is a headless CMS for managing content which is delivered through an API. Fusio is an API management platform for data and business logic. Choose based on whether editors or API developers are your main users.',
    'rows' => [
        'Type' => 'Headless CMS',
        'License' => 'MIT community edition, commercial Enterprise edition',
        'Built with' => 'Node.js',
        'API styles' => 'REST, GraphQL through a plugin',
        'Data sources' => 'Own content model on PostgreSQL, MySQL, MariaDB or SQLite',
        'Custom logic' => 'Controllers, services, policies and middlewares in JavaScript or TypeScript',
        'Access control' => 'Roles and API tokens, SSO and audit logs are commercial',
        'Developer portal' => 'Not included',
        'Monetization' => 'Not included',
        'Client SDKs' => 'JavaScript client',
        'AI agents' => 'MCP server',
        'Hosting' => 'Self-hosted or Strapi cloud',
    ],
    'strengths' => [
        'Comfortable editing interface for non technical users',
        'Content types, media library, drafts and localization',
        'Large plugin ecosystem and community',
    ],
    'fusio' => [
        'Works with existing database tables without a content model',
        'Rate limits, scopes, developer portal and plans for API consumers',
    ],
    'chooseThem' => [
        'Editors write and publish content',
        'You build a website or app around content',
        'You want to develop in JavaScript or TypeScript',
    ],
    'chooseFusio' => [
        'The API itself is your product',
        'You need to connect existing databases or services',
        'You need quotas, billing and developer registration',
    ],
    'faq' => [
        'Is Fusio a headless CMS?' => 'No. Fusio has no editorial workflow or media library, it is made to build and manage APIs.',
        'Can I use Strapi and Fusio together?' => 'Yes. Fusio can proxy the Strapi API and add scopes, rate limits and plans for external consumers.',
    ],
    'sources' => [
        'Strapi documentation' => 'https://docs.strapi.io',
        'Strapi on GitHub' => 'https://github.com/strapi/strapi',
    ],
    'related' => [
        'directus',
        'ghost',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
