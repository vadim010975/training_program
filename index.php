<?php
declare(strict_types=1);

use App\Api;

require $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    Api::getAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    if (!empty($_POST['name']) && !empty($_POST['program'])) {
        Api::setDays($_POST);
    } else {
        header("Access-Control-Allow-Origin: *");
        header($_SERVER["SERVER_PROTOCOL"] . " 400 Bad Request");
    }
}

