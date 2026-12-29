<?php
/**
 * @var \MODX\Revolution\modX $modx
 * @var array $namespace
 */

if (is_file($namespace['path'] . 'vendor/autoload.php')) {
    require_once $namespace['path'] . 'vendor/autoload.php';
} else {
    // Fallback PSR-4 autoloader when composer install was not run (vendor/ is not in the repo)
    spl_autoload_register(function ($class) use ($namespace) {
        if (strpos($class, 'SimpleSearch\\') !== 0) {
            return;
        }
        $file = $namespace['path'] . 'src/' . str_replace('\\', '/', substr($class, 13)) . '.php';
        if (is_file($file)) {
            require $file;
        }
    });
}

$modx->services->add('simplesearch', function($c) use ($modx) {
    return new SimpleSearch\SimpleSearch($modx);
});
