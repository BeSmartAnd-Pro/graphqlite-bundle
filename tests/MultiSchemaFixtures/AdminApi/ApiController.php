<?php

namespace TheCodingMachine\GraphQLite\Bundle\Tests\MultiSchemaFixtures\AdminApi;

use TheCodingMachine\GraphQLite\Annotations\Query;

final class ApiController
{
    #[Query]
    public function payload(): Payload
    {
        return new Payload();
    }

    #[Query]
    public function adminSecret(): string
    {
        return 'admin';
    }
}
