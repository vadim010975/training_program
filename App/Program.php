<?php
declare(strict_types=1);

namespace App;

class Program
{
    public static function getAll(): array
    {
        require ($_SERVER['DOCUMENT_ROOT'] . '/db/data.php');

        /** @var array $data */

        file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/db/data.dat', serialize($data));

        $newData = unserialize(file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/db/data.dat'));
//        print_r($newData);
        return $newData;
//        $newData = [];
//        foreach ($data as $val) {
//            $newVal = $val;
//            foreach ($newVal['program'] as &$item) {
//                $item['exercise']['img'] = 'http:\\\\' . $_SERVER['HTTP_HOST'] . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . $item['exercise']['img'];
//            }
//            $newData[] = $newVal;
//        }
    }

    public static function get(string $name): array
    {
//        require ($_SERVER['DOCUMENT_ROOT'] . '/db/data.php');
//
//        /** @var array $data */

        $data = unserialize(file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/db/data.dat'));

        foreach ($data as $val) {
            if ($name === $val['name']) {
                return $val;
            }
        }
        return [];
    }

    public static function set($day): array
    {
        $data = unserialize(file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/db/data.dat'));

        foreach ($data as &$item) {
            if ($day['name'] === $item['name']) {
                for ($i = 0; $i < count($day['program']) - 1; $i++) {
                    $item['program'][$i]['description'] = $day['program'][$i]['description'];
                    $item['program'][$i]['approaches'] = $day['program'][$i]['approaches'];
                    $item['program'][$i]['repetitions'] = $day['program'][$i]['repetitions'];
                    if ($day['program'][$i]['exercise']['img'] !== 'same') {
                        print_r($_FILES);
                    }
                }
            }
        }
        file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/db/data.dat', serialize($data));

        $data = unserialize(file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/db/data.dat'));

        foreach ($data as $val) {
            if ($day['name'] === $val['name']) {
                return $val;
            }
        }
        return [];
    }
}