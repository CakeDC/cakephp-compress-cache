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
namespace CakeDC\CompressCache\Cache\Engine;

use Cake\Cache\Cache;
use Cake\Cache\CacheEngine;
use Cake\Cache\CacheEngineInterface;
use DateInterval;
use Psr\SimpleCache\CacheInterface;
use RuntimeException;
use Throwable;

/**
 * Compress Storage engine for cache.
 *
 * Stores values compressed in wrapped cache engine. Useful to decrease the size of cached data in cache engine (redis)
 *
 * In configuration key `wrapped` put the actual cache engine that will keep the data.
 */
class CompressEngine extends CacheEngine
{
    /**
     * The wrapped cache engine instance.
     */
    protected CacheInterface&CacheEngineInterface $wrappedEngine;

    /**
     * Default configuration.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [
        'wrapped' => [], // Configuration for the actual cache engine to use
        'level' => -1,
        'warnOnWriteFailures' => true,
    ];

    /**
     * Initializes the Cache Engine
     */
    public function init(array $config = []): bool
    {
        parent::init($config);

        if (empty($this->_config['wrapped'])) {
            throw new RuntimeException('CompressedEngine requires a "wrapped" engine configuration.');
        }

        // Create a unique temporary name for the wrapped engine to avoid conflicts
        // This ensures the wrapped engine configuration doesn't leak or conflict with other named configs.
        $wrappedConfigName = 'compressed_wrapped_cache_' . uniqid();
        Cache::setConfig($wrappedConfigName, $this->_config['wrapped']);

        $this->wrappedEngine = Cache::pool($wrappedConfigName);

        return true;
    }

    /**
     * @inheritDoc
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $compressedValue = $this->wrappedEngine->get($key);

        if ($compressedValue === null) {
            return $default;
        }

        try {
            $decompressedValue = $this->decompress($compressedValue);

            return unserialize($decompressedValue);
        } catch (Throwable $e) {
            // Log the error if decompression fails, e.g., corrupted data
            if ($this->_config['warnOnWriteFailures']) {
                $this->warning(sprintf(
                    'Failed to decompress cache key "%s": %s',
                    $key,
                    $e->getMessage(),
                ));
            }

            return $default;
        }
    }

    /**
     * @inheritDoc
     */
    public function set(string $key, mixed $value, DateInterval|int|null $ttl = null): bool
    {
        $serializedValue = serialize($value);

        try {
            $compressedValue = $this->compress($serializedValue);
        } catch (Throwable $e) {
            // Log the error if compression fails
            if ($this->_config['warnOnWriteFailures']) {
                $this->warning(sprintf(
                    'Failed to compress data for cache key "%s": %s',
                    $key,
                    $e->getMessage(),
                ));
            }

            return false;
        }

        return $this->wrappedEngine->set($key, $compressedValue, $ttl);
    }

    /**
     * @inheritDoc
     */
    public function delete(string $key): bool
    {
        return $this->wrappedEngine->delete($key);
    }

    /**
     * @inheritDoc
     */
    public function clear(): bool
    {
        return $this->wrappedEngine->clear();
    }

    /**
     * @inheritDoc
     */
    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        $compressedValues = $this->wrappedEngine->getMultiple($keys);
        $results = [];

        foreach ($compressedValues as $key => $compressedValue) {
            if ($compressedValue === null) {
                $results[$key] = $default;
                continue;
            }
            try {
                $decompressedValue = $this->decompress($compressedValue);
                $results[$key] = unserialize($decompressedValue);
            } catch (Throwable $e) {
                if ($this->_config['warnOnWriteFailures']) {
                    $this->warning(sprintf(
                        'Failed to decompress cache key "%s" in getMultiple: %s',
                        $key,
                        $e->getMessage(),
                    ));
                }
                $results[$key] = $default;
            }
        }

        return $results;
    }

    /**
     * @inheritDoc
     */
    public function setMultiple(iterable $values, DateInterval|int|null $ttl = null): bool
    {
        $compressedValues = [];
        $success = true;

        foreach ($values as $key => $value) {
            $serializedValue = serialize($value);
            try {
                $compressedValues[$key] = $this->compress($serializedValue);
            } catch (Throwable $e) {
                if ($this->_config['warnOnWriteFailures']) {
                    $this->warning(sprintf(
                        'Failed to compress data for cache key "%s" in setMultiple: %s',
                        $key,
                        $e->getMessage(),
                    ));
                }
                $success = false; // Mark as partial failure
            }
        }

        // Only attempt to set the values that were successfully compressed
        if (!empty($compressedValues)) {
            $success = $this->wrappedEngine->setMultiple($compressedValues, $ttl) && $success;
        }

        return $success;
    }

    /**
     * @inheritDoc
     */
    public function deleteMultiple(iterable $keys): bool
    {
        return $this->wrappedEngine->deleteMultiple($keys);
    }

    /**
     * @inheritDoc
     */
    public function has(string $key): bool
    {
        return $this->wrappedEngine->has($key);
    }

    /**
     * Compresses the data using gzcompress.
     *
     * @throws \RuntimeException If the compression fails.
     */
    protected function compress(string $data): string
    {
        $level = (int)$this->_config['level']; // Ensure level is an int

        $compressed = gzcompress($data, $level);
        if ($compressed === false) {
            throw new RuntimeException('gzcompress failed.');
        }

        return $compressed;
    }

    /**
     * Decompresses the data using gzuncompress.
     *
     * @throws \RuntimeException If the gzuncompress fails.
     */
    protected function decompress(string $data): string
    {
        $decompressed = gzuncompress($data);
        if ($decompressed === false) {
            throw new RuntimeException('gzuncompress failed.');
        }

        return $decompressed;
    }

    /**
     * @inheritDoc
     */
    public function increment(string $key, int $offset = 1): int|false
    {
        return $this->wrappedEngine->increment($key, $offset);
    }

    /**
     * @inheritDoc
     */
    public function decrement(string $key, int $offset = 1): int|false
    {
        return $this->wrappedEngine->decrement($key, $offset);
    }

    /**
     * @inheritDoc
     */
    public function clearGroup(string $group): bool
    {
        return $this->wrappedEngine->clearGroup($group);
    }
}
