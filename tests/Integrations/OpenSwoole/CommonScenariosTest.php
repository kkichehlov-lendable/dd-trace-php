<?php

namespace DDTrace\Tests\Integrations\OpenSwoole;

use DDTrace\Tag;
use DDTrace\Tests\Common\SpanAssertion;

class CommonScenariosTest extends \DDTrace\Tests\Integrations\Swoole\CommonScenariosTest
{
    public static function getAppIndexScript()
    {
        return __DIR__ . '/../../Frameworks/OpenSwoole/index.php';
    }

    protected static function getInis()
    {
        return array_merge(parent::getInis(), [
            'extension' => 'openswoole.so',
            'openswoole.enable_coroutine' => 'Off',
        ]);
    }

    protected static function getEnvs()
    {
        return array_merge(parent::getEnvs(), [
            'DD_TRACE_SIDECAR_TRACE_SENDER' => 'true',
        ]);
    }

    public static function getTestedLibrary()
    {
        return 'ext-openswoole';
    }

    public function provideSpecs()
    {
        return $this->buildDataProvider(
            [
                'A simple GET request returning a string' => [
                    SpanAssertion::build(
                        'web.request',
                        'swoole_test_app',
                        'web',
                        'GET /simple'
                    )->withExactTags([
                        'http.method' => 'GET',
                        'http.url' => 'http://localhost/simple?key=value&<redacted>',
                        'http.status_code' => '200',
                        Tag::SPAN_KIND => 'server',
                        Tag::COMPONENT => 'swoole',
                    ]),
                ],
                'A simple GET request with a view' => [
                    SpanAssertion::build(
                        'web.request',
                        'swoole_test_app',
                        'web',
                        'GET /simple_view'
                    )->withExactTags([
                        'http.method' => 'GET',
                        'http.url' => 'http://localhost/simple_view?key=value&<redacted>',
                        'http.status_code' => '200',
                        Tag::SPAN_KIND => 'server',
                        Tag::COMPONENT => 'swoole',
                    ]),
                ],
                'A GET request with an exception' => [
                    SpanAssertion::build(
                        'web.request',
                        'swoole_test_app',
                        'web',
                        'GET /error'
                    )->withExactTags([
                        'http.method' => 'GET',
                        'http.url' => 'http://localhost/error?key=value&<redacted>',
                        'http.status_code' => '500',
                        'error.stack' => "#0 %a{main}",
                        Tag::SPAN_KIND => 'server',
                        Tag::COMPONENT => 'swoole',
                    ])->setError('Exception', 'Uncaught Exception: Error page'),
                ],
            ]
        );
    }
}
