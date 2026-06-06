<?php

namespace App\Services\Engine;

use App\Services\Operations\CalculateOperation;
use App\Services\Operations\CompareOperation;

class EngineService
{
    protected $calculate;
    protected $compare;

    public function __construct(
        CalculateOperation $calculate,
        CompareOperation $compare
    ) {
        $this->calculate = $calculate;
        $this->compare = $compare;
    }

    public function run(array $data, string $colA, string $colB)
    {
        $headers = $data[0];

        $indexA = array_search($colA, $headers);
        $indexB = array_search($colB, $headers);

        if ($indexA === false || $indexB === false) {
            throw new \Exception("Columns not found");
        }

        // Remove headers from data
        $rows = array_slice($data, 1);

        // STEP 1: Calculate Difference
        $rows = $this->calculate->execute($rows, $indexA, $indexB);
        $headers[] = "Difference";

        // STEP 2: Compare columns
        $rows = $this->compare->execute($rows, $indexA, $indexB);
        $headers[] = "Match_Status";

        return array_merge([$headers], $rows);
    }
}