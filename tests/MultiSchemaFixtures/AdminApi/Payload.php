<?php

namespace TheCodingMachine\GraphQLite\Bundle\Tests\MultiSchemaFixtures\AdminApi;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Type;

#[Type(name: 'Payload')]
final class Payload
{
    #[Field]
    public string $secretValue = 'value';
}
