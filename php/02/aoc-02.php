<?php

// - declaring variables

use Symfony\Component\VarDumper\VarDumper;

$report = "";
$successes = 0;
const UNSAFE = 0;
const SAFE = 1;

// - file handeling

$inputFile = fopen("input.txt", "r") or die("Unable to open file!");
$input = fread($inputFile, filesize("input.txt"));
fclose($inputFile);

// - getting it into a workable format

$reportArray = explode("\n", $input);

// - getting the answer

foreach ($reportArray as $report) {
    $successes += reportSafety($report);
}
echo $successes;


// - functions

function reportSafety(string $report): int
{
    $reportVals = explode(" ", $report);
    $revReportVals = array_reverse($reportVals);
    $sorted = $reportVals;
    sort($sorted);
    // check if its sorted (all increasing or all decreasing)
    if ($sorted != $reportVals && $sorted != $revReportVals) {
        return UNSAFE;
    }
    // check if any values increase by less then 1 or more then 3
    $count = count($reportVals);
    for ($i = 0; $i < ($count - 1); $i++) {
        $temp = abs($reportVals[$i] - $reportVals[($i + 1)]);
        if ($temp < 1 || $temp > 3) {
            return UNSAFE;
        }
    }
    return SAFE;
}
