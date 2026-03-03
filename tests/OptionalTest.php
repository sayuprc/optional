<?php

declare(strict_types=1);

namespace Sayuprc\Optional\Tests;

use PHPUnit\Framework\TestCase;
use Sayuprc\Optional\Optional;

class OptionalTest extends TestCase
{
    public function testOfCreatesOptionalWithValue(): void
    {
        $optional = Optional::of('test');

        $this->assertTrue($optional->isPresent());
        $this->assertFalse($optional->isEmpty());
        $this->assertSame('test', $optional->get());
    }

    public function testOfThrowsExceptionForNull(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Optional::of(null);
    }

    public function testOfNullableCreatesOptionalWithValue(): void
    {
        $optional = Optional::ofNullable('test');

        $this->assertTrue($optional->isPresent());
        $this->assertSame('test', $optional->get());
    }

    public function testOfNullableCreatesEmptyOptionalForNull(): void
    {
        $optional = Optional::ofNullable(null);

        $this->assertFalse($optional->isPresent());
        $this->assertTrue($optional->isEmpty());
    }

    public function testEmptyCreatesEmptyOptional(): void
    {
        $optional = Optional::empty();

        $this->assertFalse($optional->isPresent());
        $this->assertTrue($optional->isEmpty());
    }

    public function testGetThrowsExceptionWhenEmpty(): void
    {
        $this->expectException(\RuntimeException::class);
        Optional::empty()->get();
    }

    public function testOrElseReturnsValueWhenPresent(): void
    {
        $optional = Optional::of('test');

        $this->assertSame('test', $optional->orElse('default'));
    }

    public function testOrElseReturnsDefaultWhenEmpty(): void
    {
        $optional = Optional::empty();

        $this->assertSame('default', $optional->orElse('default'));
    }

    public function testOrElseGetReturnsValueWhenPresent(): void
    {
        $optional = Optional::of('test');

        $this->assertSame('test', $optional->orElseGet(fn() => 'default'));
    }

    public function testOrElseGetInvokesSupplierWhenEmpty(): void
    {
        $optional = Optional::empty();

        $this->assertSame('default', $optional->orElseGet(fn() => 'default'));
    }

    public function testOrElseThrowReturnsValueWhenPresent(): void
    {
        $optional = Optional::of('test');

        $this->assertSame('test', $optional->orElseThrow(fn() => new \RuntimeException()));
    }

    public function testOrElseThrowThrowsExceptionWhenEmpty(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('No value');

        Optional::empty()->orElseThrow(fn() => new \RuntimeException('No value'));
    }

    public function testMapTransformsValue(): void
    {
        $optional = Optional::of(5);
        $mapped = $optional->map(fn($x) => $x * 2);

        $this->assertTrue($mapped->isPresent());
        $this->assertSame(10, $mapped->get());
    }

    public function testMapReturnsEmptyForEmptyOptional(): void
    {
        $optional = Optional::empty();
        $mapped = $optional->map(fn($x) => $x * 2);

        $this->assertTrue($mapped->isEmpty());
    }

    public function testFlatMapTransformsValue(): void
    {
        $optional = Optional::of(5);
        $mapped = $optional->flatMap(fn($x) => Optional::of($x * 2));

        $this->assertTrue($mapped->isPresent());
        $this->assertSame(10, $mapped->get());
    }

    public function testFlatMapReturnsEmptyForEmptyOptional(): void
    {
        $optional = Optional::empty();
        $mapped = $optional->flatMap(fn($x) => Optional::of($x * 2));

        $this->assertTrue($mapped->isEmpty());
    }

    public function testFilterKeepsValueWhenPredicateMatches(): void
    {
        $optional = Optional::of(10);
        $filtered = $optional->filter(fn($x) => $x > 5);

        $this->assertTrue($filtered->isPresent());
        $this->assertSame(10, $filtered->get());
    }

    public function testFilterRemovesValueWhenPredicateDoesNotMatch(): void
    {
        $optional = Optional::of(3);
        $filtered = $optional->filter(fn($x) => $x > 5);

        $this->assertTrue($filtered->isEmpty());
    }

    public function testIfPresentInvokesConsumerWhenPresent(): void
    {
        $called = false;
        Optional::of('test')->ifPresent(function($value) use (&$called) {
            $called = true;
        });

        $this->assertTrue($called);
    }

    public function testIfPresentDoesNotInvokeConsumerWhenEmpty(): void
    {
        $called = false;
        Optional::empty()->ifPresent(function($value) use (&$called) {
            $called = true;
        });

        $this->assertFalse($called);
    }

    public function testIfPresentOrElseInvokesConsumerWhenPresent(): void
    {
        $consumerCalled = false;
        $emptyActionCalled = false;

        Optional::of('test')->ifPresentOrElse(
            function($value) use (&$consumerCalled) {
                $consumerCalled = true;
            },
            function() use (&$emptyActionCalled) {
                $emptyActionCalled = true;
            }
        );

        $this->assertTrue($consumerCalled);
        $this->assertFalse($emptyActionCalled);
    }

    public function testIfPresentOrElseInvokesEmptyActionWhenEmpty(): void
    {
        $consumerCalled = false;
        $emptyActionCalled = false;

        Optional::empty()->ifPresentOrElse(
            function($value) use (&$consumerCalled) {
                $consumerCalled = true;
            },
            function() use (&$emptyActionCalled) {
                $emptyActionCalled = true;
            }
        );

        $this->assertFalse($consumerCalled);
        $this->assertTrue($emptyActionCalled);
    }
}
