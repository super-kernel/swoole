<?php

declare(strict_types=1);

namespace SuperKernel\Swoole\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerExceptionInterface;
use RuntimeException;
use SuperKernel\Swoole\Exception\InvalidSwooleConfigurationException;
use SuperKernel\Swoole\Exception\SupervisorException;
use SuperKernel\Swoole\Exception\SwooleExceptionInterface;

use function is_a;

final class ExceptionMarkerTest extends TestCase
{
    public function testEveryExceptionOfThePackageImplementsItsMarker(): void
    {
        self::assertTrue(is_a(SupervisorException::class, SwooleExceptionInterface::class, true));
        self::assertTrue(is_a(SupervisorException::class, RuntimeException::class, true));
        self::assertTrue(is_a(InvalidSwooleConfigurationException::class, SwooleExceptionInterface::class, true));
        self::assertTrue(is_a(InvalidSwooleConfigurationException::class, InvalidArgumentException::class, true));
        self::assertTrue(is_a(InvalidSwooleConfigurationException::class, ContainerExceptionInterface::class, true));
    }
}
