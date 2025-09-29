<?php

// - declaring variables

$arrayL = [];
$arrayR = [];
$result = 0;
$temp = [];
const LEFT = 0;
const RIGHT = 1;

// - file handeling

$inputFile = fopen("input.txt", "r") or die("Unable to open file!");
$input = fread($inputFile, filesize("input.txt"));
fclose($inputFile);

// - getting it into a workable format
// current values in the array are stored like ["12345   12345"]
// the next code will seperate the left and right columbs and place them in seperate arrays, and then sort both arrays
$arrayLeftAndRight = explode("\n", $input);
foreach ($arrayLeftAndRight as $LRString) { 
    $temp = explode("   ", $LRString);
    array_push($arrayL, (int)$temp[LEFT]);
    array_push($arrayR, (int)$temp[RIGHT]);
}
sort($arrayL);
sort($arrayR);

// - calculating the answer

$count = count($arrayL);
for ($i = 0; $i < $count; $i++) { 
    $result += abs($arrayL[$i] - $arrayR[$i]);
}

echo $result;
