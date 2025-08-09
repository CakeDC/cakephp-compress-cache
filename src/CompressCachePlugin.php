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
namespace CakeDC\CompressCache;

use Cake\Core\BasePlugin;

/**
 * Plugin for CompressCache
 */
class CompressCachePlugin extends BasePlugin
{
    /**
     * @inheritDoc
     */
    protected ?string $name = 'CakeDC/CompressCache';

    /**
     * @inheritDoc
     */
    protected bool $bootstrapEnabled = false;

    /**
     * @inheritDoc
     */
    protected bool $consoleEnabled = false;

    /**
     * @inheritDoc
     */
    protected bool $middlewareEnabled = false;

    /**
     * @inheritDoc
     */
    protected bool $servicesEnabled = false;

    /**
     * @inheritDoc
     */
    protected bool $routesEnabled = false;
}
