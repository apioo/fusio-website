<?php

$comparison = [
    'name' => 'Tyk',
    'summary' => 'Tyk is an API gateway written in Go, with a paid dashboard and developer portal. Fusio is an API management platform which combines the management features with the implementation of the API.',
    'rows' => [
        'Type' => 'API gateway and management platform',
        'License' => 'MPL 2.0 gateway, dashboard and developer portal require a license',
        'Built with' => 'Go',
        'API styles' => 'REST, GraphQL, gRPC, TCP and MCP',
        'Data sources' => 'Upstream services, GraphQL data graphs across APIs',
        'Custom logic' => 'Middleware in Go, JavaScript, Python or through gRPC plugins',
        'Access control' => 'Keys, JWT, OAuth2, OpenID Connect, rate limits and quotas',
        'Developer portal' => 'Available, requires a license',
        'Monetization' => 'Through the licensed developer portal',
        'Client SDKs' => 'Not part of the gateway',
        'AI agents' => 'AI gateway and MCP support',
        'Hosting' => 'Self-managed, hybrid or Tyk Cloud',
    ],
    'strengths' => [
        'Fast gateway with broad protocol support including GraphQL and gRPC',
        'Multi data center and Kubernetes support',
        'Commercial support and a hosted cloud',
    ],
    'fusio' => [
        'Developer portal and backend UI are included in the Apache 2.0 edition',
        'Builds endpoints from databases and custom code without a separate service',
    ],
    'chooseThem' => [
        'You run a microservice architecture and need a gateway',
        'You need gRPC, TCP or federated GraphQL',
        'You want a vendor with a hosted or hybrid offering',
    ],
    'chooseFusio' => [
        'You want one self-hosted tool to build and manage a REST API',
        'You need a developer portal and UI without a license key',
        'Your APIs are mostly backed by databases or simple services',
    ],
    'faq' => [
        'Is the Tyk developer portal open source?' => 'No. The gateway and pump are open source under MPL 2.0, the dashboard and developer portal require a license key.',
        'Can Fusio and Tyk be used together?' => 'Yes. You can build APIs with Fusio and place a gateway like Tyk in front of them.',
    ],
    'sources' => [
        'Tyk open source documentation' => 'https://tyk.io/docs/tyk-open-source',
        'Tyk pricing' => 'https://tyk.io/pricing/',
    ],
    'related' => [
        'kong',
        'wso2',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
