<?php
namespace Collections;

use Interfaces\ListInterface;

class LinkedList implements ListInterface {
    private array $nodes = [];

    public function add(mixed $element): void {
        $this->nodes[] = $element;
    }

    public function addAt(int $index, mixed $element): void {
        array_splice($this->nodes, $index, 0, [$element]);
    }

    public function get(int $index) {
        return $this->nodes[$index] ?? null;
    }

    public function set(int $index, mixed $element): void {
        $this->nodes[$index] = $element;
    }

    public function removeAt(int $index) {
        if (isset($this->nodes[$index])) {
            $removed = $this->nodes[$index];
            array_splice($this->nodes, $index, 1);
            return $removed;
        }
        return null;
    }

    public function remove(mixed $element): bool {
        $index = array_search($element, $this->nodes, true);
        if ($index !== false) {
            array_splice($this->nodes, $index, 1);
            return true;
        }
        return false;
    }

    public function indexOf(mixed $element): int {
        $index = array_search($element, $this->nodes, true);
        return $index === false ? -1 : $index;
    }

    public function contains(mixed $element): bool {
        return in_array($element, $this->nodes, true);
    }

    public function clear(): void {
        $this->nodes = [];
    }

    public function isEmpty(): bool {
        return empty($this->nodes);
    }

    public function count(): int {
        return count($this->nodes);
    }

    public function getIterator(): \Traversable {
        return new \ArrayIterator($this->nodes);
    }
}
