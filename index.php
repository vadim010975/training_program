<?php
declare(strict_types=1);

use App\Api;

require $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['name'])) {
        Api::get($_GET['name']);
    } else {
        Api::getAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    if (!empty($_POST['data'])) {
        Api::set($_POST);
    } else {
        header("Access-Control-Allow-Origin: *");
        header($_SERVER["SERVER_PROTOCOL"] . " 400 Bad Request");
    }
}

