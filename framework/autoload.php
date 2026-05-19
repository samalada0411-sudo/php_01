<?php
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/../framework/',
        __DIR__ . '/../controllers/'
    ];
    
    foreach ($paths as $path) {
        $fn = $path . $class . '.php';
        if (file_exists($fn)) {
            require_once $fn;
            return true;
        }
    }
    return false;
});