<?php

namespace TheCodingMachine\GraphQLite\Bundle\DependencyInjection;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;
use TheCodingMachine\GraphQLite\Bundle\GraphiQL\EndpointResolver;

final class OverblogGraphiQLEndpointWiringPass implements CompilerPassInterface
{
    //@todo https://github.com/symfony/symfony/blob/master/src/Symfony/Component/DependencyInjection/Tests/Compiler/RemoveUnusedDefinitionsPassTest.php
    public function process(ContainerBuilder $container): void
    {
        if (!interface_exists(\Overblog\GraphiQLBundle\Config\GraphiQLControllerEndpoint::class)) {
            return;
        }
        $endPointDefinition = new Definition(EndpointResolver::class);
        $endPointDefinition->addArgument(new Reference('request_stack'));

        /** @var array<string, mixed> $namespaces */
        $namespaces = $container->getParameter('graphqlite.namespaces');
        $endPointDefinition->addArgument(array_keys($namespaces));

        $container->setDefinition('overblog_graphiql.controller.graphql.endpoint', $endPointDefinition);
    }
}
