<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Brand extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/brand')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Brand Assets and Logos | Fusio',
            'description' => 'Download the official Fusio logo as PNG in several sizes or as scalable SVG file to feature Fusio in your articles, presentations and projects.',
            'keywords' => 'Fusio Logo, Fusio Brand Assets, Fusio Media Kit, SVG Logo, PNG Logo',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Brand',
            'tagline' => 'Official logos and brand guidelines for featuring Fusio in your marketing materials and technical content.',
        ];

        $templateFile = __DIR__ . '/../../resources/template/brand.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
