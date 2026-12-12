<?php

namespace App\Controller;

use Fusio\Marketplace\Client;
use Fusio\Marketplace\MarketplaceAppCollection;
use Fusio\Marketplace\MarketplaceBundleCollection;
use Psr\Cache\CacheItemPoolInterface;
use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;
use Sdkgen\Client\Credentials\Anonymous;

class Marketplace extends ControllerAbstract
{
    private Client $client;

    public function __construct(private CacheItemPoolInterface $cache, private ReverseRouter $reverseRouter)
    {
        $this->client = new Client('https://api.fusio-project.org', new Anonymous());
    }

    #[Get]
    #[Path('/marketplace')]
    public function show(): mixed
    {
        $data = [
            'title' => 'Marketplace: Apps and Bundles | Fusio',
            'description' => 'Browse the Fusio Marketplace for ready-made apps and bundles which you can install into your Fusio instance to extend your API platform.',
            'keywords' => 'Fusio Marketplace, Fusio Apps, Fusio Bundles, API Extensions, Fusio Developer Portal',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Marketplace',
            'tagline' => 'The central exchange for the Fusio ecosystem where the community shares frontend apps and modular bundles.',
            'bundles' => $this->getBundles(),
            'apps' => $this->getApps(),
        ];

        $templateFile = __DIR__ . '/../../resources/template/marketplace.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }

    private function getBundles(): MarketplaceBundleCollection
    {
        $item = $this->cache->getItem('fusio-marketplace-bundles');

        if ($item->isHit()) {
            $data = $item->get();
        } else {
            $data = $this->client->marketplace()->directory()->bundle()->getAll(0, 16);

            $item->expiresAfter(60 * 60 * 24);
            $item->set($data);
            $this->cache->save($item);
        }

        return $data;
    }

    private function getApps(): MarketplaceAppCollection
    {
        $item = $this->cache->getItem('fusio-marketplace-apps');

        if ($item->isHit()) {
            $data = $item->get();
        } else {
            $data = $this->client->marketplace()->directory()->app()->getAll(0, 16);

            $item->expiresAfter(60 * 60 * 24);
            $item->set($data);
            $this->cache->save($item);
        }

        return $data;
    }
}
