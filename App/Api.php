<?php
declare(strict_types=1);

namespace App;

//require $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';

use App\Program;

class Api
{
    /**
     * функция запршивает у класса Program все данные
     * и печатает их,
     * (запрос GET)
     * @return void
     */
    public static function getAll(): void
    {
        header("Access-Control-Allow-Origin: *");
        header("Content-type: application/json");
        echo json_encode(Program::getAll());
    }

    /**
     * фунция передает в класс Program программу одного дня
     * при успешной передаче возвращает http код 200
     * при неудачной передаче возвращает http код 500
     * (запрос POST, name=['день_недели'])
     * @param array $daysProgram
     * @return void
     */
    public static function setDays(array $daysProgram): void
    {
        header("Access-Control-Allow-Origin: *");
        if (Program::setDaysProgram($daysProgram)) {
            header($_SERVER["SERVER_PROTOCOL"] . " 200 OK");
        } else {
            header($_SERVER["SERVER_PROTOCOL"] . " 500 Internal Server Error");
        }
    }

}