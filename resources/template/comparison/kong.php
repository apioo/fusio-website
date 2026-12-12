<?php

$comparison = [
    'name' => 'Kong',
    'summary' => 'Kong is an API gateway which routes and secures traffic to services you already run. Fusio is an API management platform in which you can also implement the API itself. The two solve different problems and are often not direct replacements.',
    'rows' => [
        'Type' => 'API gateway',
        'License' => 'Apache 2.0 open source gateway, commercial Enterprise edition',
        'Built with' => 'Lua on Nginx and OpenResty',
        'API styles' => 'Proxies REST, GraphQL, gRPC, WebSocket and TCP traffic',
        'Data sources' => 'Upstream services, it does not query databases for you',
        'Custom logic' => 'Plugins in Lua, Go, JavaScript or Python',
        'Access control' => 'Authentication and rate limiting plugins',
        'Developer portal' => 'Enterprise and Konnect, not in the open source gateway',
        'Monetization' => 'Commercial offering',
        'Client SDKs' => 'Not part of the gateway',
        'AI agents' => 'AI gateway plugins, several features are commercial',
        'Hosting' => 'Self-hosted or Kong Konnect cloud',
    ],
    'strengths' => [
        'Built for high throughput and low latency proxying',
        'Handles protocols like gRPC, WebSocket and TCP',
        'Large plugin catalog, Kubernetes ingress controller and a large community',
    ],
    'fusio' => [
        'Creates endpoints directly from databases and custom code, not only proxies',
        'Developer portal, plans and SDK generation are part of the open source edition',
    ],
    'chooseThem' => [
        'You already have services and need a gateway in front of them',
        'You expect very high traffic volumes',
        'You need to proxy non HTTP or streaming protocols',
    ],
    'chooseFusio' => [
        'You still need to build the API, i.e. on top of a database',
        'You want a developer portal without a commercial edition',
        'Your team prefers PHP, JavaScript, Python or Java over Lua',
    ],
    'faq' => [
        'Is Fusio an alternative to Kong?' => 'For managing and publishing your own REST API it can be. As a high performance proxy for many microservices and protocols Kong is the better fit.',
        'Is Kong still open source?' => 'The open source gateway is licensed under Apache 2.0, but its latest releases are in the 3.9 line. Newer versions are published as Kong Gateway Enterprise which requires a license, so check the current state before you decide.',
    ],
    'sources' => [
        'Kong on GitHub' => 'https://github.com/Kong/kong',
        'Kong documentation' => 'https://developer.konghq.com/',
    ],
    'related' => [
        'tyk',
        'wso2',
    ],
];

$source = __FILE__;

include(__DIR__ . '/../inc/comparison.php');
