<?php

declare(strict_types=1);

namespace SuperKernel\Swoole\Exception;

use InvalidArgumentException;
use Psr\Container\ContainerExceptionInterface;

/**
 * Reports an application's SwooleConfigInterface source whose settings break the configuration contract.
 */
final class InvalidSwooleConfigurationException extends InvalidArgumentException implements
    SwooleExceptionInterface,
    ContainerExceptionInterface
{
}
