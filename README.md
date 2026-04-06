# Quill API Versioning Middleware

API Versioning middleware for the [Quill PHP Framework](https://quillphp.com).

## Installation

```bash
composer require quillphp/versioning
```

## Usage

```php
use Quill\Versioning\Versioning;

$app->use(Versioning::new([
    'header' => 'X-API-Version',
    'default' => 'v1',
]));
```

With this middleware, a request to `GET /users` with the header `X-API-Version: 1` will be internally rewritten to `GET /v1/users` for the router to match.

## Configuration

| Option | Default | Description |
|---|---|---|
| \`header\` | \`'X-API-Version'\` | The HTTP header containing the version. |
| \`query\` | \`'v'\` | The URL query parameter containing the version. |
| \`prefix\` | \`'v'\` | The prefix for the router path (e.g. \`v\` + \`1\` = \`/v1/...\`). |
| \`default\` | \`null\` | Optional: Default version to use if none is provided. |

## License

MIT
