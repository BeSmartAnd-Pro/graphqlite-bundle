# Changelog

## 4.1.0

- Merge upstream bundle v7.7.0, including configurable schema auto-reload and upstream documentation.
- Preserve independent namespace discovery, routing and caches for each schema.
- Exclude GraphQL PHP 15.52.1 and newer because GraphQLite 8.4.0 cannot load its mutable types with those releases. GraphQL PHP 15.52.0 is supported.

## 4.0.0 — 2026-09-16

### Compatibility

- Synchronize with `thecodingmachine/graphqlite-bundle` master at `ba946f12a0261829015f05d73e8263b80aeb7402` (including upstream 7.5.0).
- Require PHP 8.2+, Composer 2, Symfony ^7.4 or ^8.0, GraphQLite ^8.3.1 and the fork's validator bridge ^1.1.
- Move bundle code to `src/` and tests to `tests/`, preserving public namespaces.
- Adopt PHPUnit 11.5 and PHPStan 2; remove obsolete development packages and Travis configuration.

### Preserved fork features and fixes

- Preserve multiple named schemas, multiple PHP namespaces per schema, `/graphql/{namespace}`, the `graphqlite_endpoint` route and the schema argument of `graphqlite:dump-schema`.
- Retain `SchemaManager`, `ServerConfigManager` and `Utils\SchemaPrinterForGraphQLite` APIs.
- Support the upstream single-schema configuration as the default schema.
- Isolate discovery caches and clone the server configuration for each request; load named server configurations lazily.
- Return 404 for unknown endpoints and a console error for unknown schema names.
- Preserve schema names in `SchemaManager::addSchemaFactory()` and avoid undefined indexes for missing schemas.
- Apply upstream changes for parameter attributes, service locators, JSON errors, upload middleware, security and custom output types.
- Resolve named GraphiQL endpoints when the optional Overblog bundle is installed.
- Remove `composer/package-versions-deprecated`; raise GraphQLite and Nyholm minimum versions so older releases cannot reintroduce abandoned packages.
- Add endpoint/type isolation, warm-cache, request-context, security-rule and schema-export regressions, plus a CI dependency audit.

See README for migration details, especially requirements and manual controller construction.
