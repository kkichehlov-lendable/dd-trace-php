<?php

namespace DDTrace\Tests\Integrations\OpenSwoole;

class XWwwFormUrlencodedTest extends \DDTrace\Tests\Integrations\Swoole\XWwwFormUrlencodedTest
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
}
