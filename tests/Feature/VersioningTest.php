<?php

namespace Quill\Versioning\Tests\Feature;

use Quill\Versioning\Tests\TestCase;
use Quill\Versioning\Versioning;
use Quill\Http\Request;
use Quill\Http\HttpResponse;

class VersioningTest extends TestCase
{
    /**
     * Verify that header-based versioning rewrites the request path correctly.
     */
    public function test_header_versioning_rewrites_uri(): void
    {
        $middleware = Versioning::new(['header' => 'X-API-Version']);
        // Use just "2" because the middleware prefixes it with "v" by default.
        $request = $this->createRequest('GET', '/users', ['X-API-Version' => '2']);
        
        $capturedRequest = null;
        $handler = function(Request $req) use (&$capturedRequest) {
            $capturedRequest = $req;
            return new HttpResponse(['msg' => 'ok'], 200);
        };

        $middleware->handle($request, $handler);
        
        $this->assertNotNull($capturedRequest);
        $this->assertEquals('/v2/users', $capturedRequest->path());
    }

    /**
     * Verify that query-based versioning rewrites the request path correctly.
     */
    public function test_query_versioning_rewrites_uri(): void
    {
        $middleware = Versioning::new(['query' => 'v']);
        
        // Mock query parameter with just "3"
        $_GET['v'] = '3';
        $request = $this->createRequest('GET', '/orders');
        
        $capturedRequest = null;
        $handler = function(Request $req) use (&$capturedRequest) {
            $capturedRequest = $req;
            return new HttpResponse(['msg' => 'ok'], 200);
        };

        $middleware->handle($request, $handler);
        
        $this->assertNotNull($capturedRequest);
        $this->assertEquals('/v3/orders', $capturedRequest->path());
    }
}
