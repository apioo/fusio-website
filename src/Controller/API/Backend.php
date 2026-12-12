<?php

namespace App\Controller\API;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Backend extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/api/backend')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Backend API Reference | Fusio',
            'description' => 'OpenAPI reference of the Fusio Backend API to automate the configuration of your instance, manage actions and handle user permissions.',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'filter' => 'backend',
        ];

        $templateFile = __DIR__ . '/../../../resources/template/api.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
