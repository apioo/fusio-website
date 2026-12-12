<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Comparison extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/comparison')]
    public function show(): mixed
    {
        $data = [
            'title' => 'API Management Platform Comparison | Fusio',
            'description' => 'Compare Fusio with Kong, Tyk, WSO2, Supabase, Firebase, Hasura, Strapi, Laravel and more: API gateways, backend services, CMS and frameworks.',
            'keywords' => 'API Management Comparison, Kong Alternative, Tyk Alternative, Supabase Alternative, Firebase Alternative, API Gateway Comparison',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'show']),
            'headline' => 'Comparison',
            'tagline' => 'See how Fusio stacks up against Supabase, Kong, and Tyk to find the right tool for your architecture.',
        ];

        $templateFile = __DIR__ . '/../../resources/template/comparison.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }

    #[Get]
    #[Path('/comparison/:app')]
    public function detail(string $app): mixed
    {
        $types = $this->getAvailableTypes();
        if (in_array($app, $types)) {
            $type = $types[0];
        } else {
            $type = $app;
        }

        $name = $this->getName($type);

        $data = [
            'title' => 'Fusio vs ' . $name . ' | API Management Comparison',
            'description' => $this->getMetaDescription($type),
            'keywords' => 'Fusio vs ' . $name . ', ' . $name . ' vs Fusio, ' . $name . ' Alternative, API Management Comparison',
            'canonical' => $this->reverseRouter->getUrl([self::class, 'detail'], ['app' => $type]),
            'headline' => 'Fusio vs ' . $name,
            'tagline' => $this->getDescription($type),
        ];

        $templateFile = __DIR__ . '/../../resources/template/comparison/' . $type . '.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }

    private function getAvailableTypes(): array
    {
        $types = scandir(__DIR__ . '/../../resources/template/comparison/');
        $types = array_filter($types, fn (string $type) => !str_starts_with($type, '.'));
        return $types;
    }

    private function getName(string $type): string
    {
        return match ($type) {
            'kong' => 'Kong',
            'tyk' => 'Tyk',
            'wso2' => 'WSO2',
            'firebase' => 'Firebase',
            'supabase' => 'Supabase',
            'appwrite' => 'Appwrite',
            'postgrest' => 'PostgREST',
            'hasura' => 'Hasura',
            'dreamfactory' => 'DreamFactory',
            'strapi' => 'Strapi',
            'ghost' => 'Ghost',
            'directus' => 'Directus',
            'symfony' => 'Symfony',
            'laravel' => 'Laravel',
            'api-platform' => 'API Platform',
            default => ucfirst($type),
        };
    }

    private function getMetaDescription(string $type): string
    {
        return match ($type) {
            'kong' => 'Fusio vs Kong: compare API management and implementation with a cloud-native gateway, including license, business logic and developer portal.',
            'tyk' => 'Fusio vs Tyk: compare a PHP application platform with a Go gateway, including protocol support, custom logic and developer portal.',
            'wso2' => 'Fusio vs WSO2: compare a lightweight API platform with an enterprise integration suite, including logic execution, setup effort and governance.',
            'firebase' => 'Fusio vs Firebase: compare a self-hosted open source API platform with Google backend services, including database, portability and costs.',
            'supabase' => 'Fusio vs Supabase: compare API management with a PostgreSQL backend as a service, including data access, business logic and self-hosting.',
            'appwrite' => 'Fusio vs Appwrite: compare an API product platform with a backend as a service, including databases, realtime, developer portal and files.',
            'postgrest' => 'Fusio vs PostgREST: compare API management with a PostgreSQL REST server, including databases, business logic, access control and developer portal.',
            'hasura' => 'Fusio vs Hasura: compare a REST API platform with a GraphQL engine, including license, data sources, permissions and developer portal.',
            'dreamfactory' => 'Fusio vs DreamFactory: compare data sources, scripting, licensing and developer onboarding of both self-hosted API platforms.',
            'strapi' => 'Fusio vs Strapi: compare an API product platform with a headless CMS, including target users, custom logic, onboarding and authentication.',
            'ghost' => 'Fusio vs Ghost: compare an API engine with a publishing platform, including data flexibility, backend scripting and monetization.',
            'directus' => 'Fusio vs Directus: compare an API focused platform with a data studio, including interface, API generation, authorization and custom logic.',
            'symfony' => 'Fusio vs Symfony: how the API management platform built on Symfony components compares to building your API with the framework.',
            'laravel' => 'Fusio vs Laravel: compare an API management platform with a full-stack PHP framework, including auth, SDKs, documentation and configuration.',
            'api-platform' => 'Fusio vs API Platform: compare action based API management with a Symfony API framework, including monetization, portal and protocols.',
            default => '',
        };
    }

    private function getDescription(string $type): string
    {
        return 'A factual comparison of Fusio and ' . $this->getName($type) . ' to help you choose the fitting tool.';
    }
}
