<?php

namespace DDTrace\Tests\Integrations\OpenSwoole\CoroutinesEnabled;

class DistributedTracingTest extends \DDTrace\Tests\Integrations\OpenSwoole\DistributedTracingTest
{
    protected static function getInis()
    {
        return array_merge(parent::getInis(), [
            'openswoole.enable_coroutine' => 'On',
            'openswoole.use_fiber_context' => 'On',
        ]);
    }
}
