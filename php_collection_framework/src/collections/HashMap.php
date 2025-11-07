<?php
namespace Collections;

use Interfaces\MapInterface;

class HashMap implements MapInterface {
    private array $map = [];

    public function put(mixed $key, mixed $value): void {
        $this->map[$key] = $value;
    }

    public function get(mixed $key) {
        return $this->map[$key] ?? null;
    }

    public function removeKey(mixed $key): void {
        unset($this->map[$key]);
    }

    public function containsKey(mixed $key): bool {
        return array_key_exists($key, $this->map);
    }

    public function clear(): void {
        $this->map = [];
    }

    public function count(): int {
        return count($this->map);
    }

    public function getIterator(): \Traversable {
        return new \ArrayIterator($this->map);
    }
}
