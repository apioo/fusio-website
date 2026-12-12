<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Worker extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/worker')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Workers: PHP, JavaScript, Python and Java | Fusio',
            'description' => 'Write API logic in your preferred language. Fusio workers execute PHP, JavaScript, Python and Java code and are available on GitHub and Docker.',
            'keywords' => 'Fusio Worker, PHP Worker, JavaScript Worker, Python Worker, Java Worker, Multi-language API',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Worker',
            'tagline' => 'Execute logic in any language. Run your business code in Javascript, Python, or PHP via unified runtimes.',
        ];

        $templateFile = __DIR__ . '/../../resources/template/worker.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
