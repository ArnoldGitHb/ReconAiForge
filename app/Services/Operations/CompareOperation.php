<?php

namespace App\Services\Operations;

class CompareOperation
{
    public function execute(array $data, int $indexA, int $indexB)
    {
        $result = [];

        foreach ($data as $row) {
            $a = $row[$indexA] ?? 0;
            $b = $row[$indexB] ?? 0;

            $status = ($a == $b) ? "Match" : "Mismatch";

            $row[] = $status;

            $result[] = $row;
        }

        return $result;
    }
}