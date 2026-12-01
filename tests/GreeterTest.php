<?php

declare(strict_types=1);

namespace Winplaybox\MyPackage\Tests;

use PHPUnit\Framework\TestCase;
use Winplaybox\MyPackage\Greeter;

final class GreeterTest extends TestCase
{
    public function testGreetsByName(): void
    {
        self::assertSame('Hello, world!', Greeter::greet('world'));
    }

    public function testRejectsEmptyName(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Greeter::greet(' ');
    }
}
