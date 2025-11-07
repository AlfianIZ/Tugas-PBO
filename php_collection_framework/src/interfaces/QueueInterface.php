<?php
namespace Interfaces;

interface QueueInterface extends CollectionInterface {
    public function enqueue(mixed $element): void;
    public function dequeue();
    public function peek();
}
