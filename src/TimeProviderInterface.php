<?php

declare(strict_types=1);

namespace Solidora\Contracts;

use DateTimeImmutable;

/**
 * Injectable source of the current time.
 *
 * Depend on this interface instead of calling `new DateTimeImmutable()` or
 * `time()` directly, so tests can supply a fixed or controllable clock and
 * stay deterministic.
 *
 * Method names mirror PSR-20 (`now()`), so an implementation can also
 * implement `Psr\Clock\ClockInterface` without changes.
 */
interface TimeProviderInterface
{
    /**
     * Returns the current point in time.
     */
    public function now(): DateTimeImmutable;

    /**
     * Returns the current Unix time in milliseconds.
     */
    public function nowMilliseconds(): int;
}
