# solidora/contracts

Shared PHP contracts for **Solidora**, a multi-language ecosystem of small,
dependency-injectable providers that wrap non-deterministic globals
(time, randomness, ids, crypto, secrets).

Code that calls `time()`, `new DateTimeImmutable()` or `random_int()` directly
is hard to test. Depend on a Solidora provider interface instead, inject a real
implementation in production and a fixed or controllable one in tests.

> **Status:** early. This package currently ships interfaces only.
> Implementations will follow in separate packages.

## Installation

```bash
composer require solidora/contracts:dev-main
```

Requires PHP 8.1 or later.

## Available contracts

| Interface | Purpose |
|---|---|
| `Solidora\Contracts\TimeProviderInterface` | Current time (`now()`, `nowMilliseconds()`), PSR-20 compatible |

## Example

```php
use Solidora\Contracts\TimeProviderInterface;

final class InvoiceService
{
    public function __construct(private TimeProviderInterface $time) {}

    public function isOverdue(\DateTimeImmutable $dueDate): bool
    {
        return $this->time->now() > $dueDate;
    }
}
```

In tests, pass any implementation that returns a fixed date:

```php
$fixed = new class implements TimeProviderInterface {
    public function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('2026-01-01T00:00:00Z');
    }

    public function nowMilliseconds(): int
    {
        return $this->now()->getTimestamp() * 1000;
    }
};

$service = new InvoiceService($fixed);
```

## Other languages

Solidora providers also exist or are planned for TypeScript (`@solidora/*` on
npm and jsr) and Rust (`solidora-*` on crates.io).
See the [Solidora organisation](https://github.com/solidora).

## License

MIT
