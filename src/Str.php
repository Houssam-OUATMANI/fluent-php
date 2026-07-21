<?php

namespace HoussamOuatmani\FluentPhp;

final class Str
{
    public function __construct(private string $str)
    {
    }

    public static function make(string $value): self
    {
        return new self($value);
    }

    public function length(): int
    {
        return strlen($this->str);
    }

    public function upper(): self
    {
        $this->str = strtoupper($this->str);
        return $this;
    }

    public function lower(): self
    {
        $this->str = strtolower($this->str);
        return $this;
    }

    public function title(): self
    {
        $this->str = mb_convert_case($this->str, MB_CASE_TITLE, 'UTF-8');
        return $this;
    }

    public function snake(): self
    {
        $value = preg_replace('/(?<!^)[A-Z]/', '_$0', $this->str);
        $value = str_replace(['-', ' ', '__'], '_', $value);
        $this->str = strtolower($value);
        return $this;
    }

    public function kebab(): self
    {
        $this->snake();
        $this->str = str_replace('_', '-', $this->str);
        return $this;
    }

    public function studly(): self
    {
        $value = str_replace(['-', '_'], ' ', $this->str);
        $value = ucwords($value);
        $this->str = str_replace(' ', '', $value);
        return $this;
    }

    public function camel(): self
    {
        $this->studly();
        $this->str = lcfirst($this->str);
        return $this;
    }

    public function trim(): self
    {
        $this->str = trim($this->str);
        return $this;
    }

    public function append(string $suffix): self
    {
        $this->str .= $suffix;
        return $this;
    }

    public function prepend(string $prefix): self
    {
        $this->str = $prefix . $this->str;
        return $this;
    }

    public function replace(string $search, string $replace): self
    {
        $this->str = str_replace($search, $replace, $this->str);
        return $this;
    }

    public function contains(string $needle): bool
    {
        return str_contains($this->str, $needle);
    }

    public function substr(int $start, ?int $length = null): self
    {
        $this->str = mb_substr($this->str, $start, $length === null ? mb_strlen($this->str, 'UTF-8') : $length, 'UTF-8');
        return $this;
    }

    public function limit(int $limit, string $end = '...'): self
    {
        if ($this->length() <= $limit) {
            return $this;
        }

        $this->str = mb_substr($this->str, 0, $limit - mb_strlen($end, 'UTF-8'), 'UTF-8') . $end;
        return $this;
    }

    public function words(): array
    {
        return preg_split('/\s+/', trim($this->str)) ?: [];
    }

    public function wordCount(): int
    {
        return count($this->words());
    }

    public function explode(string $delimiter = ','): Arr
    {
        return Arr::make(explode($delimiter, $this->str));
    }

    public function startsWith(string $str): bool
    {
        return str_starts_with($this->str, $str);
    }

    public function endsWith(string $str): bool
    {
        return str_ends_with($this->str, $str);
    }

    public function get(): string
    {
        return $this->str;
    }

    public function toString(): string
    {
        return $this->get();
    }

    public function __toString(): string
    {
        return $this->get();
    }
}
