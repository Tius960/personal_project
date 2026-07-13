<?php

namespace App\Traits;

trait IdGenerator
{
    protected function generateUniqueId($prefix, $modelClass, $field, $length = 6){
        $prefix = strtoupper($prefix);
        $maxRandom = $length - strlen($prefix);
        if($maxRandom < 1){
            throw new \InvalidArgumentException("Prefix {$prefix} is too long for target length {$length}.");
        }
        do {
            $id = $prefix . strtoupper(substr(md5(uniqid('', true)), 0, $maxRandom));
        } while ($modelClass::where($field, $id)->exists());
        return $id;
    }

    protected function generateSequentialId($prefix, $modelClass, $field, $width = 3){
        $prefix = strtoupper($prefix);
        $latest = $modelClass::where($field, 'like', $prefix . '%')
            ->orderBy($field, 'desc')
            ->value($field);

        if(!$latest){
            return $prefix . str_pad(1, $width, '0', STR_PAD_LEFT);
        }

        $number = intval(substr($latest, strlen($prefix))) + 1;
        return $prefix . str_pad($number, $width, '0', STR_PAD_LEFT);
    }
}
