<?php
declare(strict_types=1);

/**
 * Copyright 2025, Cake Development Corporation (https://www.cakedc.com)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright 2025, Cake Development Corporation (https://www.cakedc.com)
 * @license MIT License (http://www.opensource.org/licenses/mit-license.php)
 */
namespace CakeDC\CompressCache\Test\TestCase\Cache\Engine;

use Cake\Cache\Cache;
use Cake\TestSuite\TestCase;
use function Cake\Core\env;

/**
 * CompressedEngineTest class
 */
class CompressedEngineTest extends TestCase
{
    /**
     * setUp method
     */
    protected function setUp(): void
    {
        parent::setUp();
        Cache::enable();
        $this->_configCache();
        Cache::clear('compress_test');
    }

    /**
     * tearDown method
     */
    protected function tearDown(): void
    {
        Cache::drop('compress_test');
        parent::tearDown();
    }

    /**
     * Helper method for testing.
     *
     * @param array $config
     */
    protected function _configCache(array $config = []): void
    {
        $defaults = [
            'className' => 'CakeDC/CompressCache.Compress',
            'wrapped' => [
                'className' => 'File',
                'prefix' => 'myapp_your_cache_configuration_',
                'path' => TMP . 'tests' . DS,
                'serialize' => true,
                'duration' => '+1 years',
                'url' => env('CACHE_YOUR_CACHE_CONFIGURATION_URL'),
            ],
            'duration' => '+1 years',
        ];
        Cache::drop('compress_test');
        Cache::setConfig('compress_test', array_merge($defaults, $config));
    }

    /**
     * Test reading and writing to the cache.
     */
    public function testReadAndWrite(): void
    {
        $result = Cache::read('test', 'compress_test');
        $this->assertNull($result);

        $data = 'this is a test of the emergency broadcasting system';
        Cache::write('test', $data, 'compress_test');
        $this->assertFileExists(TMP . 'tests/myapp_your_cache_configuration_test');

        $result = Cache::read('test', 'compress_test');
        $expecting = $data;
        $this->assertSame($expecting, $result);

        Cache::delete('test', 'compress_test');
    }
}
