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
            'title' => 'Fusio | Open Source API Management for Humans and AI Agents',
            'description' => 'Open source, self-hosted API management platform. Turn databases and services into secured, documented REST APIs, by hand or with AI agents over MCP.',
            'keywords' => 'Open Source API Management, Self-hosted API Gateway, Database to REST API, MCP Server, AI Agents, Developer Portal',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
        ];

        $templateFile = __DIR__ . '/../../resources/template/index.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
