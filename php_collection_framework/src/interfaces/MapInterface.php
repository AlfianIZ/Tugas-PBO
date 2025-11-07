<?php
namespace Interfaces;

interface MapInterface extends \Countable, \IteratorAggregate {
    public function put(mixed $key, mixed $value): void;
    public function get(mixed $key);
    public function removeKey(mixed $key): void;
    public function containsKey(mixed $key): bool;
    public function clear(): void;
}
