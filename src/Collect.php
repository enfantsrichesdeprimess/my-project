<?php

namespace Practice\Collect;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use JsonSerializable;

class Collect implements Countable, IteratorAggregate, JsonSerializable
{
    private array $items;

    public function __construct(iterable $items = [])
    {
        $this->items = is_array($items) ? $items : iterator_to_array($items);
    }

    public static function make(iterable $items = []): self
    {
        return new self($items);
    }

    public function all(): array
    {
        return $this->items;
    }

    public function toArray(): array
    {
        return $this->items;
    }

    public function map(callable $callback): self
    {
        $items = [];

        foreach ($this->items as $key => $item) {
            $items[$key] = $callback($item, $key);
        }

        return new self($items);
    }

    public function filter(?callable $callback = null): self
    {
        if ($callback === null) {
            return new self(array_filter($this->items));
        }

        $items = [];

        foreach ($this->items as $key => $item) {
            if ($callback($item, $key)) {
                $items[$key] = $item;
            }
        }

        return new self($items);
    }

    public function values(): self
    {
        return new self(array_values($this->items));
    }

    public function first(?callable $callback = null, $default = null)
    {
        if ($callback === null) {
            foreach ($this->items as $item) {
                return $item;
            }

            return $default;
        }

        foreach ($this->items as $key => $item) {
            if ($callback($item, $key)) {
                return $item;
            }
        }

        return $default;
    }

    public function pluck(string $key): self
    {
        return $this->map(fn($item) => self::extractValue($item, $key));
    }

    public function implode(string $glue): string
    {
        return implode($glue, array_map(static fn($item) => (string)$item, $this->items));
    }

    public function sum(?callable $callback = null)
    {
        $values = $callback ? $this->map($callback)->all() : $this->items;

        return array_sum($values);
    }

    public function avg(?callable $callback = null): float
    {
        $values = $callback ? $this->map($callback)->all() : $this->items;
        $count = count($values);

        return $count ? array_sum($values) / $count : 0.0;
    }

    public function only(array $keys): self
    {
        $items = [];

        foreach ($keys as $key) {
            if (array_key_exists($key, $this->items)) {
                $items[$key] = $this->items[$key];
            }
        }

        return new self($items);
    }

    public function except(array $keys): self
    {
        $items = $this->items;

        foreach ($keys as $key) {
            unset($items[$key]);
        }

        return new self($items);
    }

    public function where(string $key, $value): self
    {
        return $this->filter(
            fn($item) => self::extractValue($item, $key) === $value
        )->values();
    }

    public function sortBy($callback): self
    {
        $items = $this->items;

        uasort($items, function ($left, $right) use ($callback) {
            $leftValue = is_string($callback)
                ? self::extractValue($left, $callback)
                : $callback($left);
            $rightValue = is_string($callback)
                ? self::extractValue($right, $callback)
                : $callback($right);

            return $leftValue <=> $rightValue;
        });

        return new self($items);
    }

    public function get($key, $default = null)
    {
        return $this->items[$key] ?? $default;
    }

    public function push($value): self
    {
        $items = $this->items;
        $items[] = $value;

        return new self($items);
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->items);
    }

    public function jsonSerialize(): array
    {
        return $this->items;
    }

    private static function extractValue($item, string $key)
    {
        if (is_array($item)) {
            return $item[$key] ?? null;
        }

        if (is_object($item)) {
            return $item->{$key} ?? null;
        }

        return null;
    }
}
