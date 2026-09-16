<?php

namespace TheCodingMachine\GraphQLite\Bundle\Tests\MultiSchemaFixtures\PublicApi;

use TheCodingMachine\GraphQLite\Annotations\Query;

final class ApiController
{
    #[Query]
    public function payload(): Payload
    {
        return new Payload();
    }

    #[Query]
    public function publicMessage(): string
    {
        return 'public';
    }
}
