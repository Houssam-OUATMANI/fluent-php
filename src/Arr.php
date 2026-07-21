<?php

namespace HoussamOuatmani\FluentPhp;

final class Arr
{
    public function __construct(private array $items = [])
    {
    }

    public static function make(array $items = []): self
    {
        return new self($items);
    }

    public function get(): array
    {
        return $this->items;
    }

    public function all(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    public function push(mixed $value): self
    {
        $this->items[] = $value;
        return $this;
    }

    public function prepend(mixed $value): self
    {
        array_unshift($this->items, $value);
        return $this;
    }

    public function merge(array $items): self
    {
        $this->items = array_merge($this->items, $items);
        return $this;
    }

    public function map(callable $callback): self
    {
        $this->items = array_map($callback, $this->items);
        return $this;
    }

    public function filter(callable $callback): self
    {
        $this->items = array_filter($this->items, $callback, ARRAY_FILTER_USE_BOTH);
        return $this;
    }

    public function reduce(callable $callback, mixed $initial = null): mixed
    {
        return array_reduce($this->items, $callback, $initial);
    }

    public function each(callable $callback): self
    {
        foreach ($this->items as $key => $value) {
            $callback($value, $key);
        }

        return $this;
    }

    public function unique(): self
    {
        $this->items = array_values(array_unique($this->items));
        return $this;
    }

    public function sort(callable|null $callback = null): self
    {
        if ($callback === null) {
            sort($this->items);
        } else {
            usort($this->items, $callback);
        }

        return $this;
    }

    public function sortKeys(): self
    {
        ksort($this->items);
        return $this;
    }

    public function diff(array $items): self
    {
        $this->items = array_values(array_diff($this->items, $items));
        return $this;
    }

    public function intersect(array $items): self
    {
        $this->items = array_values(array_intersect($this->items, $items));
        return $this;
    }

    public function reverse(): self
    {
        $this->items = array_reverse($this->items);
        return $this;
    }

    public function flatten(int $depth = PHP_INT_MAX): self
    {
        $this->items = $this->flattenItems($this->items, $depth);
        return $this;
    }

    public function keys(): array
    {
        return array_keys($this->items);
    }

    public function values(): self
    {
        $this->items = array_values($this->items);
        return $this;
    }

    public function first(mixed $default = null): mixed
    {
        if ($this->isEmpty()) {
            return $default;
        }

        return reset($this->items);
    }

    public function last(mixed $default = null): mixed
    {
        if ($this->isEmpty()) {
            return $default;
        }

        return end($this->items);
    }

    public function has(string|int $key): bool
    {
        return array_key_exists($key, $this->items);
    }

    public function getAt(string|int $key, mixed $default = null): mixed
    {
        return $this->has($key) ? $this->items[$key] : $default;
    }

    public function slice(int $offset, ?int $length = null): self
    {
        $this->items = array_slice($this->items, $offset, $length, true);
        return $this;
    }

    public function chunk(int $size): self
    {
        $this->items = array_chunk($this->items, $size, true);
        return $this;
    }

    public function pluck(string $key, mixed $default = null): self
    {
        $this->items = array_map(static fn ($item) => is_array($item) && array_key_exists($key, $item) ? $item[$key] : $default, $this->items);
        return $this;
    }

    public function groupBy(callable|string $key): self
    {
        $grouped = [];

        foreach ($this->items as $item) {
            $groupKey = is_callable($key)
                ? $key($item)
                : (is_array($item) && array_key_exists($key, $item) ? $item[$key] : null);

            $grouped[$groupKey][] = $item;
        }

        $this->items = $grouped;
        return $this;
    }

    public function flip(): self
    {
        $this->items = array_flip($this->items);
        return $this;
    } 

    public function toJson(int $flags = 0): string
    {
        return json_encode($this->items, $flags) ?: '[]';
    }

    public function toString(string $separator = ','): string
    {
        $values = array_map(
            static fn (mixed $item): string => is_scalar($item) || $item === null ? (string) $item : json_encode($item),
            $this->items
        );

        return implode($separator, $values);
    }

    public function __toString(): string
    {
        return $this->toJson();
    }

    private function flattenItems(array $items, int $depth): array
    {
        if ($depth < 1) {
            return $items;
        }

        $result = [];

        foreach ($items as $item) {
            if (is_array($item)) {
                $result = array_merge($result, $this->flattenItems($item, $depth - 1));
                continue;
            }

            $result[] = $item;
        }

        return $result;
    }
}
