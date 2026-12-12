<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Partner extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/partner')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Partners and Supporters | Fusio',
            'description' => 'Meet the partners who support the open source development of Fusio, and get in touch if you want to support the future of the project.',
            'keywords' => 'Fusio Partner, Open Source Sponsor, Fusio Supporter, JetBrains',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Partner',
            'tagline' => 'Organizations and experts actively contributing to the growth and sustainability of the Fusio platform.',
        ];

        $templateFile = __DIR__ . '/../../resources/template/partner.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
