<?php
declare(strict_types=1);

function load($classname): void
{
    // $_SERVER['DOCUMENT_ROOT'] - абсолютный путь корня
    $file = $_SERVER['DOCUMENT_ROOT'] . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $classname).'.php';
    if (file_exists($file)) {
        require_once($file);
    }
}
// регистрация
spl_autoload_register('load');


//function load($classname): void
//{
//    echo "Класс - " . $classname;
//    echo "<br>";
//    $file = $_SERVER['DOCUMENT_ROOT'] . "\\" . str_replace('\\', DIRECTORY_SEPARATOR, $classname) . '.php';
//    echo "Новый путь - " . $file;
//    echo "<br>";
//    if (file_exists($file)) {
//        require_once($file);
//    }
//}
//
//// регистрация
//spl_autoload_register('load');