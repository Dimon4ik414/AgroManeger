<?php
spl_autoload_register(function ($class) {
    $className = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    echo "\nClass: {$className}\n";
    $file = __DIR__ . DIRECTORY_SEPARATOR . $className . '.php';
    echo "\nFile {$file}\n";
    if (is_file($file)) {
        require_once $file;
    }
}, true, false);

$Boris = new Dog("1", "Борис", 80.025);
$Meme = new Sheep("1", "Мэмэ", 70.890);
