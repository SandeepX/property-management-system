<?php

namespace App\CustomServices;


class ViewOldDataHelper
{
    public static function getData($key, $data = [])
    {
        if (old($key))
            return old($key);
        elseif ($data)
            return $data->$key;
        else
            return '';
    }
}