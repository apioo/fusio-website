<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Platform extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/platform')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Platform: Core Concepts and Architecture | Fusio',
            'description' => 'Learn how Fusio works: operations, actions, schemas, connections, events, cronjobs and triggers, plus AI agents and workers for custom logic.',
            'keywords' => 'Fusio Architecture, API Operations, API Actions, TypeSchema, Event Driven API, AI Agents',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Platform',
            'tagline' => 'An overview of the core entities and unique concepts that form the foundation of the Fusio API management platform.',
        ];

        $templateFile = __DIR__ . '/../../resources/template/platform.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
