<?php

declare(strict_types=1);

namespace TheCodingMachine\GraphQLite\Bundle\Manager;

use TheCodingMachine\GraphQLite\Bundle\Server\ServerConfig;

class ServerConfigManager
{
    /** @var array<string, ServerConfig> $serverConfigs */
    protected array $serverConfigs = [];

    protected ?int $debugFlag = null;

    /** @var list<\GraphQL\Validator\Rules\ValidationRule> */
    protected array $validationRules = [];

    public function __construct(
        protected readonly SchemaManager $schemaManager,
        private readonly ?\Psr\Container\ContainerInterface $configLocator = null,
    ) {
    }

    public function addConfig(string $namespace, ServerConfig $serverConfig): void
    {
        $this->serverConfigs[$namespace] = $serverConfig;
    }

    /** @param array<string, ServerConfig> $configs */
    public function setConfigs(array $configs): void
    {
        $this->serverConfigs = $configs;
    }

    public function getConfigByNamespace(string $namespace): ?ServerConfig
    {
        if (!isset($this->serverConfigs[$namespace]) && $this->configLocator?->has($namespace)) {
            $config = $this->configLocator->get($namespace);
            if (!$config instanceof ServerConfig) {
                throw new \LogicException('Expected a GraphQLite server configuration.');
            }
            $this->serverConfigs[$namespace] = $config;
        }
        if (!isset($this->serverConfigs[$namespace])) {
            $schema = $this->schemaManager->getSchemaByNamespace($namespace);
            if ($schema === null) {
                return null;
            }
            $config = new ServerConfig();
            $config->setSchema($schema);
            $this->serverConfigs[$namespace] = $config;

            if ($this->debugFlag !== null) {
                $this->serverConfigs[$namespace]->setDebugFlag($this->debugFlag);
            }

            $this->serverConfigs[$namespace]->setValidationRules($this->validationRules);
        }

        return $this->serverConfigs[$namespace];
    }

    public function setDebugFlag(int $flag): void
    {
        $this->debugFlag = $flag;
    }

    public function getDebugFlag(): ?int
    {
        return $this->debugFlag;
    }

    /** @param list<\GraphQL\Validator\Rules\ValidationRule> $rules */
    public function setValidationRules(array $rules): void
    {
        $this->validationRules = $rules;
    }
}
