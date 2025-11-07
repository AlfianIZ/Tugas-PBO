<?php
namespace Collections;

use Interfaces\CollectionInterface;

class Stack implements CollectionInterface {
    private array $stack = [];

    public function push(mixed $element): void {
        array_push($this->stack, $element);
    }

    public function pop() {
        return array_pop($this->stack);
    }

    public function peek() {
        return end($this->stack);
    }

    public function add(mixed $element): void {
        $this->push($element);
    }

    public function remove(mixed $element): bool {
        $index = array_search($element, $this->stack, true);
        if ($index !== false) {
            array_splice($this->stack, $index, 1);
            return true;
        }
        return false;
    }

    public function clear(): void {
        $this->stack = [];
    }

    public function contains(mixed $element): bool {
        return in_array($element, $this->stack, true);
    }

    public function isEmpty(): bool {
        return empty($this->stack);
    }

    public function count(): int {
        return count($this->stack);
    }

    public function getIterator(): \Traversable {
        return new \ArrayIterator(array_reverse($this->stack));
    }
}
