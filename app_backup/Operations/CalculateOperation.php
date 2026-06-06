<?php

namespace App\Services\Operations;

class CalculateOperation
{
    public function execute(array $data, int $indexA, int $indexB)
    {
        $result = [];

        foreach ($data as $row) {
            $a = $row[$indexA] ?? 0;
            $b = $row[$indexB] ?? 0;

            $difference = $a - $b;

            $row[] = $difference;

            $result[] = $row;
        }

        return $result;
    }
}