<?php

declare(strict_types=1);

namespace TheCodingMachine\GraphQLite\Bundle\Tests;

use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\HttpFoundation\Request;
use TheCodingMachine\GraphQLite\Bundle\Manager\SchemaManager;
use TheCodingMachine\GraphQLite\Bundle\Tests\MultiSchemaFixtures\PublicApi\ApiController as PublicController;
use TheCodingMachine\GraphQLite\Bundle\Tests\MultiSchemaFixtures\AdminApi\ApiController as AdminController;

final class MultiNamespaceTest extends TestCase
{
    private function kernel(bool $default = true, bool $introspection = true): GraphQLiteTestingKernel
    {
        $public = __NAMESPACE__.'\\MultiSchemaFixtures\\PublicApi';
        $admin = __NAMESPACE__.'\\MultiSchemaFixtures\\AdminApi';
        return new class(enableSecurity: false, introspection: $introspection, schemaNamespaces: [
            $default ? 'default' : 'public' => ['controllers' => [$public], 'types' => [$public]],
            'admin' => ['controllers' => [$admin], 'types' => [$admin]],
        ]) extends GraphQLiteTestingKernel {
            public function configureContainer(ContainerBuilder $c, LoaderInterface $loader): void
            {
                parent::configureContainer($c, $loader);
                $c->register(PublicController::class, PublicController::class);
                $c->register(AdminController::class, AdminController::class);
            }
        };
    }

    public function testEndpointsAreIsolatedAcrossRequestsAndWarmCache(): void
    {
        for ($boot = 0; $boot < 2; ++$boot) {
            $kernel = $this->kernel();
            try {
                foreach (['/graphql' => 'publicMessage', '/graphql/admin' => 'adminSecret', '/graphql/default' => 'publicMessage'] as $path => $field) {
                    $response = $kernel->handle(Request::create($path, 'GET', ['query' => '{ '.$field.' }']));
                    self::assertSame(200, $response->getStatusCode(), (string) $response->getContent());
                    self::assertArrayHasKey($field, json_decode($response->getContent(), true)['data']);
                }
                foreach (['/graphql' => 'adminSecret', '/graphql/admin' => 'publicMessage'] as $path => $field) {
                    $response = $kernel->handle(Request::create($path, 'GET', ['query' => '{ '.$field.' }']));
                    $body = json_decode($response->getContent(), true);
                    self::assertArrayHasKey('errors', $body);
                    self::assertStringContainsString('Cannot query field', $body['errors'][0]['message']);
                }
                self::assertSame(404, $kernel->handle(Request::create('/graphql/missing'))->getStatusCode());
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testTypesWithTheSameGraphqlNameAreIsolated(): void
    {
        $kernel = $this->kernel();
        try {
            foreach (['/graphql' => 'publicValue', '/graphql/admin' => 'secretValue'] as $path => $field) {
                $response = $kernel->handle(Request::create($path, 'GET', ['query' => '{ payload { '.$field.' } }']));
                self::assertSame(['data' => ['payload' => [$field => 'value']]], json_decode($response->getContent(), true));
            }
            $manager = $kernel->getContainer()->get(\TheCodingMachine\GraphQLite\Bundle\Manager\ServerConfigManager::class);
            self::assertNull($manager->getConfigByNamespace('default')->getContext());
            self::assertNull($manager->getConfigByNamespace('admin')->getContext());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testNamedSchemasDoNotRequireADefaultSchema(): void
    {
        $kernel = $this->kernel(default: false);
        try {
            self::assertSame(200, $kernel->handle(Request::create('/graphql/public', 'GET', ['query' => '{ publicMessage }']))->getStatusCode());
            self::assertSame(404, $kernel->handle(Request::create('/graphql'))->getStatusCode());
            $manager = $kernel->getContainer()->get(SchemaManager::class);
            self::assertNull($manager->getSchemaByNamespace('missing'));
        } finally {
            $kernel->shutdown();
        }
    }

    public function testSecurityValidationRulesApplyToEverySchema(): void
    {
        $kernel = $this->kernel(introspection: false);
        try {
            foreach (['/graphql', '/graphql/admin'] as $path) {
                $response = $kernel->handle(Request::create($path, 'GET', ['query' => '{ __schema { queryType { name } } }']));
                self::assertArrayHasKey('errors', json_decode($response->getContent(), true));
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testDumpSchemaSelectsNamespace(): void
    {
        $kernel = $this->kernel();
        try {
            $tester = new CommandTester((new Application($kernel))->find('graphqlite:dump-schema'));
            self::assertSame(Command::SUCCESS, $tester->execute(['schema' => 'admin']));
            self::assertStringContainsString('adminSecret', $tester->getDisplay());
            self::assertStringNotContainsString('publicMessage', $tester->getDisplay());
            self::assertSame(Command::INVALID, $tester->execute(['schema' => 'missing']));
            self::assertStringContainsString('Unknown GraphQL schema', $tester->getDisplay());
        } finally {
            $kernel->shutdown();
        }
    }
}
