<?php

$comparison = [
    'name' => 'Ghost',
    'summary' => 'Ghost is a publishing platform for blogs, newsletters and paid memberships with an API. Fusio is a tool to build and manage APIs. They rarely compete and are compared here for teams looking for an API backend for content.',
    'rows' => [
        'Type' => 'Publishing platform and headless CMS',
        'License' => 'MIT',
        'Built with' => 'Node.js',
        'API styles' => 'REST Content API and Admin API',
        'Data sources' => 'Posts, pages and members in MySQL',
        'Custom logic' => 'Webhooks, integrations and themes',
        'Access control' => 'API keys and member access levels',
        'Developer portal' => 'No portal for API developers',
        'Monetization' => 'Paid memberships and newsletters through Stripe',
        'Client SDKs' => 'JavaScript libraries',
        'AI agents' => 'Not a core feature',
        'Hosting' => 'Self-hosted or Ghost(Pro)',
    ],
    'strengths' => [
        'Excellent writing and publishing experience',
        'Memberships, newsletters and SEO built in',
        'Ready-made themes for websites',
    ],
    'fusio' => [
        'Any data model, not limited to posts and pages',
        'API management with scopes, rate limits and developer portal',
    ],
    'chooseThem' => [
        'You run a blog, magazine or newsletter',
        'You want to charge readers for content',
        'Authors need a polished editor',
    ],
    'chooseFusio' => [
        'Your data is not editorial content',
        'You want to charge developers for API usage',
        'You need custom endpoints and logic',
    ],
    'faq' => [
        'Is Fusio a Ghost alternative?' => 'Not for publishing. If you need a blog or newsletter, use Ghost. Fusio is meant for custom APIs.',
        'Do both support monetization?' => 'Yes, but differently. Ghost charges readers for memberships, Fusio charges API consumers through plans and points.',
    ],
    'sources' => [
        'Ghost documentation' => 'https://docs.ghost.org',
        'Ghost on GitHub' => 'https://github.com/TryGhost/Ghost',
    ],
    'related' => [
        'strapi',
        'directus',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
