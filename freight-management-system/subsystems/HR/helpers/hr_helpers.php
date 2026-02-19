<?php
namespace HR\Helpers;

class HRHelpers
{
    public static function formatName($first, $last)
    {
        return trim($first . ' ' . $last);
    }
}
