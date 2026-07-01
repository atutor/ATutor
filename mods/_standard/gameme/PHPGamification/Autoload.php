<?php
/**
 * PHPGamification SPL autoloader.
 * @param string $classname The name of the class to load
 */
function PHPGamificationAutoload($className)
{
//    var_dump($class);
    $classArray = explode("\\", $className);
    $class = array_pop($classArray);
    //    var_dump($class);
    //    $class = str_replace('TiagoGouvea\\', '', $class);
    //    $class = str_replace('\\', '', $class);
    $file = dirname(__FILE__) . DIRECTORY_SEPARATOR . $class . '.class.php';
    //Can't use __DIR__ as it's only in PHP 5.3+
    if (is_readable($file))
        require_once $file;
    else {
//        var_dump($file);
//        die();
        $class = array_pop($classArray) . DIRECTORY_SEPARATOR . $class;
        $file = dirname(__FILE__) . DIRECTORY_SEPARATOR . $class . '.class.php';
        if (is_readable($file))
            require_once $file;
        else {
            // Notfound.
        }
    }
}

// SPL autoloading is available in all supported PHP versions (5.1.2+). The old
// __autoload() magic function was removed in PHP 8, so the version-check fallback
// that defined it is obsolete and triggers a fatal "no longer supported" error
// at compile time. Register unconditionally instead.
spl_autoload_register('PHPGamificationAutoload');