<?php

declare(strict_types=1);

namespace SuperKernel\Swoole\Provider;

use Psr\Container\ContainerExceptionInterface;
use SuperKernel\Attribute\FactoryProvider;
use SuperKernel\Config\Exception\ConfigurationNotFoundException;
use SuperKernel\Contract\ConfigInterface;
use SuperKernel\Swoole\Config\SwooleConfigInterface;
use SuperKernel\Swoole\Exception\InvalidSwooleConfigurationException;

use function sprintf;
use function str_starts_with;

/** @internal The container calls it for SwooleConfigInterface; inject that interface instead. */
#[FactoryProvider(SwooleConfigInterface::class)]
final readonly class SwooleConfigProvider
{
    /**
     * @throws ContainerExceptionInterface         when the application's Swoole configuration cannot be resolved
     * @throws ConfigurationNotFoundException      when no Swoole configuration source is declared
     * @throws InvalidSwooleConfigurationException for daemon mode without a PID file, a relative PID file path, or a
     *                                             socket buffer size outside 1..4294967295 bytes
     */
    public function __invoke(ConfigInterface $config): SwooleConfigInterface
    {
        $configuration = $config->get(SwooleConfigInterface::class)
            ?? throw new ConfigurationNotFoundException(sprintf(
                'No configuration source is registered for %s.',
                SwooleConfigInterface::class,
            ));
        $daemon = $configuration->daemon();
        $pidFile = $configuration->pidFile();

        if ($daemon && null === $pidFile) {
            throw new InvalidSwooleConfigurationException(
                'Daemon mode requires an absolute PID file path; SwooleConfigInterface::pidFile() returned null.',
            );
        }

        if (null !== $pidFile && !str_starts_with($pidFile, '/')) {
            throw new InvalidSwooleConfigurationException(sprintf(
                'The PID file path must be absolute; SwooleConfigInterface::pidFile() returned "%s".',
                $pidFile,
            ));
        }

        $socketBufferSize = $configuration->socketBufferSize();
        if (1 > $socketBufferSize || 4294967295 < $socketBufferSize) {
            throw new InvalidSwooleConfigurationException(sprintf(
                'The socket buffer size must be between 1 and 4294967295 bytes; '
                . 'SwooleConfigInterface::socketBufferSize() returned %d.',
                $socketBufferSize,
            ));
        }

        return $configuration;
    }
}
