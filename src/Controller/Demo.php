<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Demo extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/demo')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Live Demo: Backend and Developer Portal | Fusio',
            'description' => 'Try Fusio online without installation. Log in to the hosted demo and explore the backend, the developer portal, the live API and its documentation.',
            'keywords' => 'Fusio Demo, API Management Demo, Developer Portal Demo, API Sandbox, Try Fusio Online',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Demo',
            'tagline' => 'Explore a fully hosted Fusio instance. Test the management interface, the developer portal, and the API engine in real-time.',
        ];

        $templateFile = __DIR__ . '/../../resources/template/demo.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
