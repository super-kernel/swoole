<?php

declare(strict_types=1);

namespace SuperKernel\Swoole\Exception;

use RuntimeException;

/**
 * Reports a failure of the main process's supervision: its runtime, daemon mode, PID file, signals, or a child.
 */
final class SupervisorException extends RuntimeException implements SwooleExceptionInterface
{
}
