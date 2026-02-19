<?php
namespace HR\Helpers;

class HRValidator
{
    public static function validateRequired(array $data, array $fields)
    {
        $missing = [];
        foreach ($fields as $f) {
            if (empty($data[$f])) {
                $missing[] = $f;
            }
        }
        return $missing;
    }
}
