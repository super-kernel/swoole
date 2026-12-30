<?php

declare(strict_types=1);

namespace SuperKernel\Swoole\Exception;

use Throwable;

/**
 * Marks failures owned by the Swoole component, so that callers can catch every one of them.
 */
interface SwooleExceptionInterface extends Throwable
{
}
