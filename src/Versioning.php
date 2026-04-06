<?php

declare(strict_types=1);

namespace Quill\Versioning;

use Quill\Contracts\ConfigurableMiddleware;
use Quill\Contracts\MiddlewareInterface;
use Quill\Http\Request;

/**
 * API Versioning middleware for Quill.
 * Allows mapping a version (from header or query) to a path prefix.
 */
class Versioning implements MiddlewareInterface
{
    use ConfigurableMiddleware;

    /** @var array<string, mixed> */
    protected array $config = [];



    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $this->config = array_merge(self::defaults(), $config);
    }

    /**
     * @return array<string, mixed>
     */
    protected static function defaults(): array
    {
        return [
            'header'  => 'X-API-Version',
            'query'   => 'v',
            'prefix'  => 'v', // e.g. 'v' + '1' = '/v1/...'
            'default' => null,
        ];
    }

    public function handle(Request $request, callable $next): mixed
    {
        $version = $this->extractVersion($request);

        if ($version) {
            $path = $request->path();
            $prefix = '/' . $this->config['prefix'] . $version;
            
            // Only prefix if not already prefixed
            if (!str_starts_with($path, $prefix)) {
                $newPath = $prefix . ($path === '/' ? '' : $path);
                $request = $request->withPath($newPath);
            }
        } elseif ($this->config['default']) {
            $path = $request->path();
            $prefix = '/' . $this->config['prefix'] . $this->config['default'];
            if (!str_starts_with($path, $prefix)) {
                $newPath = $prefix . ($path === '/' ? '' : $path);
                $request = $request->withPath($newPath);
            }
        }

        return $next($request);
    }

    private function extractVersion(Request $request): ?string
    {
        // 1. Header
        $header = $this->config['header'];
        $val = $request->header($header);
        if ($val !== null) {
            return $val;
        }

        // 2. Query
        $query = $this->config['query'];
        if ($query) {
            $val = $request->query($query);
            if ($val !== null) {
                return (string)$val;
            }
        }

        return null;
    }
}
