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
    protected $name = 'CakeDC/CompressCache';

    /**
     * @inheritDoc
     */
    protected $bootstrapEnabled = false;

    /**
     * @inheritDoc
     */
    protected $consoleEnabled = false;

    /**
     * @inheritDoc
     */
    protected $middlewareEnabled = false;

    /**
     * @inheritDoc
     */
    protected $servicesEnabled = false;

    /**
     * @inheritDoc
     */
    protected $routesEnabled = false;
}
