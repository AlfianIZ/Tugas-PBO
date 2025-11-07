<?php
namespace Collections;

use Interfaces\QueueInterface;

class Queue implements QueueInterface {
    private array $queue = [];

    public function enqueue(mixed $element): void {
        $this->queue[] = $element;
    }

    public function dequeue() {
        return array_shift($this->queue);
    }

    public function peek() {
        return $this->queue[0] ?? null;
    }

    public function add(mixed $element): void {
        $this->enqueue($element);
    }

    public function remove(mixed $element): bool {
        $index = array_search($element, $this->queue, true);
        if ($index !== false) {
            array_splice($this->queue, $index, 1);
            return true;
        }
        return false;
    }

    public function clear(): void {
        $this->queue = [];
    }

    public function contains(mixed $element): bool {
        return in_array($element, $this->queue, true);
    }

    public function isEmpty(): bool {
        return empty($this->queue);
    }

    public function count(): int {
        return count($this->queue);
    }

    public function getIterator(): \Traversable {
        return new \ArrayIterator($this->queue);
    }
}
