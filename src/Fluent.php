<?php

namespace HoussamOuatmani\FluentPhp;

final class Fluent
{
    public static function str(string $value): Str
    {
        return new Str($value);
    }

    public static function num(int|float $value): Number
    {
        return new Number($value);
    }

    public static function arr(array $items = []): Arr
    {
        return new Arr($items);
    }
}
