<?php

declare(strict_types=1);

namespace Sayuprc\Optional;

/**
 * A container object which may or may not contain a non-null value.
 *
 * @template T
 */
final class Optional
{
    /**
     * @param T|null $value
     */
    private function __construct(
        private readonly mixed $value,
        private readonly bool $isPresent
    ) {
    }

    /**
     * Returns an Optional with the specified present non-null value.
     *
     * @template U
     * @param U $value
     * @return Optional<U>
     * @throws \InvalidArgumentException if value is null
     */
    public static function of(mixed $value): self
    {
        if ($value === null) {
            throw new \InvalidArgumentException('Value must not be null');
        }

        return new self($value, true);
    }

    /**
     * Returns an Optional describing the specified value, if non-null,
     * otherwise returns an empty Optional.
     *
     * @template U
     * @param U|null $value
     * @return Optional<U>
     */
    public static function ofNullable(mixed $value): self
    {
        return $value === null ? self::empty() : self::of($value);
    }

    /**
     * Returns an empty Optional instance.
     *
     * @template U
     * @return Optional<U>
     */
    public static function empty(): self
    {
        return new self(null, false);
    }

    /**
     * If a value is present, returns true, otherwise false.
     *
     * @return bool
     */
    public function isPresent(): bool
    {
        return $this->isPresent;
    }

    /**
     * If a value is not present, returns true, otherwise false.
     *
     * @return bool
     */
    public function isEmpty(): bool
    {
        return !$this->isPresent;
    }

    /**
     * If a value is present, returns the value, otherwise throws an exception.
     *
     * @return T
     * @throws \RuntimeException if no value is present
     */
    public function get(): mixed
    {
        if (!$this->isPresent) {
            throw new \RuntimeException('No value present');
        }

        return $this->value;
    }

    /**
     * Returns the value if present, otherwise returns other.
     *
     * @param T $other
     * @return T
     */
    public function orElse(mixed $other): mixed
    {
        return $this->isPresent ? $this->value : $other;
    }

    /**
     * Returns the value if present, otherwise invokes supplier and returns the result.
     *
     * @param callable(): T $supplier
     * @return T
     */
    public function orElseGet(callable $supplier): mixed
    {
        return $this->isPresent ? $this->value : $supplier();
    }

    /**
     * Returns the value if present, otherwise throws an exception from the supplier.
     *
     * @template X of \Throwable
     * @param callable(): X $exceptionSupplier
     * @return T
     * @throws X if no value is present
     */
    public function orElseThrow(callable $exceptionSupplier): mixed
    {
        if ($this->isPresent) {
            return $this->value;
        }

        throw $exceptionSupplier();
    }

    /**
     * If a value is present, apply the provided mapping function to it.
     *
     * @template U
     * @param callable(T): U $mapper
     * @return Optional<U>
     */
    public function map(callable $mapper): self
    {
        if (!$this->isPresent) {
            return self::empty();
        }

        return self::ofNullable($mapper($this->value));
    }

    /**
     * If a value is present, apply the provided Optional-bearing mapping function to it.
     *
     * @template U
     * @param callable(T): Optional<U> $mapper
     * @return Optional<U>
     */
    public function flatMap(callable $mapper): self
    {
        if (!$this->isPresent) {
            return self::empty();
        }

        $result = $mapper($this->value);

        if (!$result instanceof self) {
            throw new \InvalidArgumentException('Mapper must return an Optional instance');
        }

        return $result;
    }

    /**
     * If a value is present, and the value matches the given predicate,
     * return an Optional describing the value, otherwise return an empty Optional.
     *
     * @param callable(T): bool $predicate
     * @return Optional<T>
     */
    public function filter(callable $predicate): self
    {
        if (!$this->isPresent) {
            return $this;
        }

        return $predicate($this->value) ? $this : self::empty();
    }

    /**
     * If a value is present, invoke the specified consumer with the value.
     *
     * @param callable(T): void $consumer
     * @return void
     */
    public function ifPresent(callable $consumer): void
    {
        if ($this->isPresent) {
            $consumer($this->value);
        }
    }

    /**
     * If a value is present, invoke the specified consumer with the value,
     * otherwise invoke the empty action.
     *
     * @param callable(T): void $consumer
     * @param callable(): void $emptyAction
     * @return void
     */
    public function ifPresentOrElse(callable $consumer, callable $emptyAction): void
    {
        if ($this->isPresent) {
            $consumer($this->value);
        } else {
            $emptyAction();
        }
    }
}
