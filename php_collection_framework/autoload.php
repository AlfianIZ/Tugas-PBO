<?php
$srcDir = __DIR__ . '/src';

spl_autoload_register(function ($className) use ($srcDir) {
    $path = str_replace('\\', '/', $className);
    $file = "$srcDir/$path.php";
    if (file_exists($file)) {
        require_once $file;
    }
});
