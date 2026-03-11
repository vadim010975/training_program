<?php
declare(strict_types=1);

namespace App;

class Program
{
    public static function getAll(): array
    {
        require ($_SERVER['DOCUMENT_ROOT'] . '/db/data.php');

        /** @var array $data */

        return $data;
    }

    public static function setDaysProgram($daysProgram): bool
    {
        /** @var array $data */

        foreach ($data as $val) {
            if ($daysProgram['name'] === $val['name']) {
                $val['program'] = $daysProgram['program'];
                return true;
            }
        }
        return false;
    }
}