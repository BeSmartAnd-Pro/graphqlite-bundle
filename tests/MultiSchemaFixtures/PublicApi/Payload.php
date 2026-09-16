<?php

namespace TheCodingMachine\GraphQLite\Bundle\Tests\MultiSchemaFixtures\PublicApi;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Type;

#[Type(name: 'Payload')]
final class Payload
{
    #[Field]
    public string $publicValue = 'value';
}
