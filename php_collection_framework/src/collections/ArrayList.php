<?php
namespace Collections;

use Interfaces\ListInterface;

class ArrayList implements ListInterface {
    private array $items = [];

    public function add(mixed $element): void {
        $this->items[] = $element;
    }

    public function addAt(int $index, mixed $element): void {
        array_splice($this->items, $index, 0, [$element]);
    }

    public function get(int $index) {
        return $this->items[$index] ?? null;
    }

    public function set(int $index, mixed $element): void {
        $this->items[$index] = $element;
    }

    public function removeAt(int $index) {
        if (isset($this->items[$index])) {
            $removed = $this->items[$index];
            array_splice($this->items, $index, 1);
            return $removed;
        }
        return null;
    }

    public function remove(mixed $element): bool {
        $index = array_search($element, $this->items, true);
        if ($index !== false) {
            array_splice($this->items, $index, 1);
            return true;
        }
        return false;
    }

    public function indexOf(mixed $element): int {
        $index = array_search($element, $this->items, true);
        return $index === false ? -1 : $index;
    }

    public function contains(mixed $element): bool {
        return in_array($element, $this->items, true);
    }

    public function clear(): void {
        $this->items = [];
    }

    public function isEmpty(): bool {
        return empty($this->items);
    }

    public function count(): int {
        return count($this->items);
    }

    public function getIterator(): \Traversable {
        return new \ArrayIterator($this->items);
    }
}
