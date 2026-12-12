<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Index extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Fusio | Open Source API Management Platform for Humans and AI Agents',
            'description' => 'Fusio is an open source, self-hosted API management platform. Build, secure and publish REST APIs with or without an AI agent: database to REST API, API gateway, developer portal, OAuth2, SDKs and MCP.',
            'keywords' => 'Open Source API Management, API Gateway, API Management Platform, Database to REST API, Self-hosted API Management, MCP, AI Agents, Kong Alternative, Developer Portal',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
        ];

        $templateFile = __DIR__ . '/../../resources/template/index.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
