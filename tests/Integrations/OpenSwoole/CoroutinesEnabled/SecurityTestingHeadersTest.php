<?php

namespace DDTrace\Tests\Integrations\OpenSwoole\CoroutinesEnabled;

class SecurityTestingHeadersTest extends \DDTrace\Tests\Integrations\OpenSwoole\SecurityTestingHeadersTest
{
    protected static function getInis()
    {
        return array_merge(parent::getInis(), [
            'openswoole.enable_coroutine' => 'On',
            'openswoole.use_fiber_context' => 'On',
        ]);
    }
}
