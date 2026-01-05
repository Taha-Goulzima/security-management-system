<?php

session_start();

require_once '../app/Config/Database.php';
require_once '../app/Core/Router.php';
require_once '../app/Core/Controller.php';
require_once '../app/Core/Model.php';

// Autoloading could be better, but we'll stick to requiring controllers for now 
// or implement a simple autoloader if needed. For now, manual require in index or Composer is best.
// Let's implement a simple PSR-4 style autoloader for our map.

spl_autoload_register(function ($class) {
    // project-specific namespace prefix
    $prefix = 'App\\';

    // base directory for the namespace prefix
    $base_dir = __DIR__ . '/../app/';

    // does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // no, move to the next registered autoloader
        return;
    }

    // get the relative class name
    $relative_class = substr($class, $len);

    // replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // if the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

$router = new \App\Core\Router();

// Load Routes
require_once '../routes/web.php';

$router->dispatch();
