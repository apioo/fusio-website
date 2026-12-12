<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Ecosystem extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/ecosystem')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Ecosystem: Tools and Open Source Projects | Fusio',
            'description' => 'Discover the projects around Fusio: Marketplace, SDKgen, TypeHub, Grid, Plant, Pulse, the Framework starter, PSX, TypeSchema and TypeAPI.',
            'keywords' => 'Fusio Ecosystem, SDKgen, TypeHub, TypeAPI, TypeSchema, PSX Framework, Open Source API Tools',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Ecosystem',
            'tagline' => 'Besides our core product, we offer additional services and open-source projects to augment the functionality of Fusio.',
        ];

        $templateFile = __DIR__ . '/../../resources/template/ecosystem.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
