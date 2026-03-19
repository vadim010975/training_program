<?php
declare(strict_types=1);

namespace App;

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
     * функция запршивает у класса Program данные одного дня недели
     * аргумент - день недели
     * @param string $name
     * @return void
     */
    public static function get(string $name): void
    {
        header("Access-Control-Allow-Origin: *");
        header("Content-type: application/json");
        echo json_encode(Program::get($name));
    }

    /**
     * фунция передает в класс Program программу одного дня
     * при успешной передаче возвращает http код 200
     * при неудачной передаче возвращает http код 500
     * (запрос POST, name=['день_недели'])
     * @param array $request
     * @return void
     */
    public static function set(array $request): void
    {
        header("Access-Control-Allow-Origin: *");
        $res = Program::set(json_decode($request['data'], true));
        if (count($res) > 0) {
            header($_SERVER["SERVER_PROTOCOL"] . " 200 OK");
            echo json_encode($res);
        } else {
            header($_SERVER["SERVER_PROTOCOL"] . " 500 Internal Server Error");
        }
    }

}