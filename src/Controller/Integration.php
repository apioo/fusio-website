<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Integration extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/integration')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Sample Apps in PHP, Python, Go, C# and Java | Fusio',
            'description' => 'Sample projects on GitHub which show how to integrate the Fusio API into your own CLI and backend applications with PHP, Python, Go, C# and Java.',
            'keywords' => 'Fusio Samples, API Integration Example, Fusio PHP, Fusio Python, Fusio Go, Fusio Java',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Integration',
            'tagline' => 'Build faster with reference implementations and code samples for authentication and API consumption.',
        ];

        $templateFile = __DIR__ . '/../../resources/template/integration.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
