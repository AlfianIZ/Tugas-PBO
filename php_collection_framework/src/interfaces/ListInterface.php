<?php
namespace Interfaces;

interface ListInterface extends CollectionInterface {
    public function get(int $index);
    public function set(int $index, mixed $element): void;
    public function addAt(int $index, mixed $element): void;
    public function removeAt(int $index);
    public function indexOf(mixed $element): int;
}
