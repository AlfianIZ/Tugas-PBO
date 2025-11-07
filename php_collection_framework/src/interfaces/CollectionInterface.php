<?php
namespace Interfaces;

interface CollectionInterface extends \Countable, \IteratorAggregate {
    public function add(mixed $element): void;
    public function remove(mixed $element): bool;
    public function clear(): void;
    public function contains(mixed $element): bool;
    public function isEmpty(): bool;
}
