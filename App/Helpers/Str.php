<?php

namespace App\Helpers;

/**
 * Хелперы работы с строками
 * */
class Str
{
    public static function getRandomString($length = 10)
    {
        return substr(md5(uniqid() . microtime()), 0, $length);
    }


}