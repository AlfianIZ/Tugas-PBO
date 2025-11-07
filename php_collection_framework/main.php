<?php
require_once __DIR__ . '/autoload.php';

use Collections\{ArrayList, LinkedList, Stack, Queue, HashMap};

echo "=== ArrayList ===\n";
$list = new ArrayList();
$list->add("A");
$list->add("B");
$list->add("C");

foreach ($list as $item) echo $item . " ";
echo "\nCount: " . count($list) . "\n\n";

echo "=== LinkedList ===\n";
$linked = new LinkedList();
$linked->add("Node1");
$linked->add("Node2");
$linked->add("Node3");

foreach ($linked as $node) echo $node . " ";
echo "\nRemoved: " . $linked->removeAt(1) . "\n";
echo "Count: " . count($linked) . "\n\n";

echo "=== Stack ===\n";
$stack = new Stack();
$stack->push("One");
$stack->push("Two");
$stack->push("Three");
echo "Pop: " . $stack->pop() . "\n";
echo "Peek: " . $stack->peek() . "\n";
echo "Count: " . count($stack) . "\n\n";

echo "=== Queue ===\n";
$queue = new Queue();
$queue->enqueue("First");
$queue->enqueue("Second");
$queue->enqueue("Third");
echo "Dequeue: " . $queue->dequeue() . "\n";
echo "Peek: " . $queue->peek() . "\n";
echo "Count: " . count($queue) . "\n\n";

echo "=== HashMap ===\n";
$map = new HashMap();
$map->put("id", 101);
$map->put("name", "Alfian");
$map->put("role", "Student");
foreach ($map as $key => $value) echo "$key => $value\n";
echo "Get 'name': " . $map->get("name") . "\n";
echo "Contains 'role'? " . ($map->containsKey("role") ? "Yes" : "No") . "\n";
echo "Count: " . count($map) . "\n";
