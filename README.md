# Fluent PHP

A lightweight PHP fluent helper library for working with strings, numbers, and arrays.

## Installation

Install via Composer:

```bash
composer require houssam-ouatmani/fluent-php
```

## Usage

### String helper

```php
use App\Fluent;

$formatted = Fluent::str(' hello world ')
    ->trim()
    ->title()
    ->replace('Hello', 'Hi')
    ->get();

echo $formatted; // Hi World
```

Supported string methods:

- `make(string $value)`
- `length()`
- `upper()`
- `lower()`
- `title()`
- `snake()`
- `kebab()`
- `studly()`
- `camel()`
- `trim()`
- `append(string $suffix)`
- `prepend(string $prefix)`
- `replace(string $search, string $replace)`
- `contains(string $needle)`
- `substr(int $start, ?int $length = null)`
- `limit(int $limit, string $end = '...')`
- `words()`
- `wordCount()`
- `explode(string $delimiter = ',')`
- `startsWith(string $str)`
- `endsWith(string $str)`
- `get()`
- `toString()`

### Number helper

```php
$value = Fluent::num(10)
    ->add(5)
    ->sub(3)
    ->mul(2)
    ->div(3)
    ->get();

echo $value; // 8
```

Supported number methods:

- `make(int|float $value)`
- `add(int|float $value)`
- `sub(int|float $value)`
- `mul(int|float $value)`
- `div(int|float $value)`
- `mod(int|float $value)`
- `abs()`
- `pow(int|float $exponent)`
- `round(int $precision = 0, int $mode = PHP_ROUND_HALF_UP)`
- `ceil()`
- `floor()`
- `negate()`
- `isEven()`
- `isOdd()`
- `between(int|float $lower, int|float $upper, bool $inclusive = true)`
- `isPositive()`
- `isNegative()`
- `get()`
- `value()`
- `toString()`

### Array helper

```php
$collection = Fluent::arr([3, 1, 2])
    ->sort()
    ->values();

print_r($collection->get()); // [1, 2, 3]
```

Supported array methods:

- `make(array $items = [])`
- `get()`
- `all()`
- `count()`
- `isEmpty()`
- `push(mixed $value)`
- `prepend(mixed $value)`
- `merge(array $items)`
- `map(callable $callback)`
- `filter(callable $callback)`
- `reduce(callable $callback, mixed $initial = null)`
- `each(callable $callback)`
- `unique()`
- `sort(callable|null $callback = null)`
- `sortKeys()`
- `diff(array $items)`
- `intersect(array $items)`
- `reverse()`
- `flatten(int $depth = PHP_INT_MAX)`
- `keys()`
- `values()`
- `first(mixed $default = null)`
- `last(mixed $default = null)`
- `has(string|int $key)`
- `getAt(string|int $key, mixed $default = null)`
- `slice(int $offset, ?int $length = null)`
- `chunk(int $size)`
- `pluck(string $key, mixed $default = null)`
- `groupBy(callable|string $key)`
- `flip()`
- `toJson(int $flags = 0)`
- `toString(string $separator = ',')`


## License

MIT

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for release notes and version history.

## About `index.php`

The `index.php` file is only needed for local examples or quick manual testing. It does not affect package publishing.

If you publish the library to Packagist, you can keep `index.php` as a demo entry point, or remove it if you want a cleaner package root.
