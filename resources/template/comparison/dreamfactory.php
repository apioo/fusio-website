<?php

$comparison = [
    'name' => 'DreamFactory',
    'summary' => 'DreamFactory generates governed REST APIs for databases and other data sources, with an open source and commercial editions. Fusio is an API management platform in which endpoints are designed or generated and published to consumers.',
    'rows' => [
        'Type' => 'API generation and data access platform',
        'License' => 'Apache 2.0 community edition, commercial editions',
        'Built with' => 'PHP',
        'API styles' => 'REST and MCP',
        'Data sources' => 'Many databases and services, SQL Server, Oracle and others are commercial',
        'Custom logic' => 'Event scripts in PHP, Python or Node.js',
        'Access control' => 'Role based access, SSO and field level controls are commercial',
        'Developer portal' => 'API documentation, no self-service developer portal',
        'Monetization' => 'No built-in billing',
        'Client SDKs' => 'OpenAPI documentation per service',
        'AI agents' => 'Built-in MCP server',
        'Hosting' => 'Self-hosted',
    ],
    'strengths' => [
        'Instant APIs for a large number of data sources',
        'Enterprise identity features such as SAML, LDAP and Active Directory',
        'Commercial support',
    ],
    'fusio' => [
        'SQL Server and Oracle are usable without a commercial edition',
        'Developer portal, plans and SDK generation for external consumers',
    ],
    'chooseThem' => [
        'You want to expose many internal data sources quickly',
        'You need enterprise SSO and identity passthrough',
        'You want a commercial vendor with support',
    ],
    'chooseFusio' => [
        'You design the API contract yourself and add custom logic per endpoint',
        'You publish the API to third party developers',
        'You want every feature in the open source edition',
    ],
    'faq' => [
        'Is DreamFactory free?' => 'There is a free open source community edition under Apache 2.0. Some connectors and security features require a commercial license.',
        'Are Fusio and DreamFactory both written in PHP?' => 'Yes, both are PHP applications which you can self-host.',
    ],
    'sources' => [
        'DreamFactory on GitHub' => 'https://github.com/dreamfactorysoftware/dreamfactory',
        'DreamFactory documentation' => 'https://docs.dreamfactory.com/',
    ],
    'related' => [
        'hasura',
        'postgrest',
        'directus',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
