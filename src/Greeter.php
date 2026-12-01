<?php

declare(strict_types=1);

namespace Winplaybox\MyPackage;

/** Replace this class with the package's real API. */
final class Greeter
{
    public static function greet(string $name): string
    {
        if (trim($name) === '') {
            throw new \InvalidArgumentException('name must not be empty');
        }

        return "Hello, {$name}!";
    }
}
