<?php

namespace App\Controller;

use App\Table;
use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;
use PSX\Http\Exception\InternalServerErrorException;

class Developers extends ControllerAbstract
{
    public function __construct(private Table\Release $releaseTable, private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/developers')]
    public function show(): mixed
    {
        $release = $this->releaseTable->findLatestRelease();
        if (empty($release)) {
            throw new InternalServerErrorException('Could not find latest release');
        }

        $data = [
            'title' => 'Download, SDKs and API Specifications | Fusio',
            'description' => 'Install Fusio via release archive, Composer or Docker, use the client SDKs, read the Backend, Consumer and System API specs and get developer tools.',
            'keywords' => 'Fusio Download, Fusio Installation, Fusio Docker, Fusio SDK, OpenAPI Specification, VS Code Plugin',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Developers',
            'tagline' => 'Start building with Fusio. Access installation guides, multi-language SDKs, and full API specifications.',
            'tagName' => $release->getTagName(),
            'htmlUrl' => $release->getHtmlUrl(),
            'assetSize' => $release->getAssetSize(),
            'assetName' => $release->getAssetName(),
            'publishedAt' => $release->getPublishedAt()->toDateTime()->format('Y-m-d'),
        ];

        $templateFile = __DIR__ . '/../../resources/template/developers.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
