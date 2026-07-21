<?php

namespace HoussamOuatmani\FluentPhp;

final class Number
{
    public function __construct(private int|float $value)
    {
    }

    public static function make(int|float $value): self
    {
        return new self($value);
    }

    public function add(int|float $value): self
    {
        $this->value += $value;
        return $this;
    }

    public function sub(int|float $value): self
    {
        $this->value -= $value;
        return $this;
    }

    public function mul(int|float $value): self
    {
        $this->value *= $value;
        return $this;
    }

    public function div(int|float $value): self
    {
        if ($value === 0) {
            throw new \InvalidArgumentException('Division by zero.');
        }

        $this->value /= $value;
        return $this;
    }

    public function mod(int|float $value): self
    {
        if ($value === 0) {
            throw new \InvalidArgumentException('Modulo by zero.');
        }

        $this->value %= $value;
        return $this;
    }

    public function abs(): self
    {
        $this->value = abs($this->value);
        return $this;
    }

    public function pow(int|float $exponent): self
    {
        $this->value = $this->value ** $exponent;
        return $this;
    }

    public function round(int $precision = 0, int $mode = PHP_ROUND_HALF_UP): self
    {
        $this->value = round($this->value, $precision, $mode);
        return $this;
    }

    public function ceil(): self
    {
        $this->value = (int) ceil($this->value);
        return $this;
    }

    public function floor(): self
    {
        $this->value = (int) floor($this->value);
        return $this;
    }

    public function negate(): self
    {
        $this->value = -$this->value;
        return $this;
    }

    public function isEven(): bool
    {
        return is_int($this->value) && $this->value % 2 === 0;
    }

    public function isOdd(): bool
    {
        return is_int($this->value) && $this->value % 2 !== 0;
    }

    public function between(int|float $lower, int|float $upper, bool $inclusive = true): bool
    {
        if ($inclusive) {
            return $this->value >= $lower && $this->value <= $upper;
        }

        return $this->value > $lower && $this->value < $upper;
    }

    public function isPositive(): bool
    {
        return $this->value > 0;
    }

    public function isNegative(): bool
    {
        return $this->value < 0;
    }

    public function get(): int|float
    {
        return $this->value;
    }

    public function value(): int|float
    {
        return $this->value;
    }

    public function toString(): string
    {
        return (string) $this->value;
    }

    public function __toString(): string
    {
        return $this->toString();
    }
}
