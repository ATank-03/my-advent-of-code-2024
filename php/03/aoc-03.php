<?php

// - declaring variables
$result = 0;
$matches = [];

// - file handeling

$inputFile = fopen("input.txt", "r") or die("Unable to open file!");
$input = fread($inputFile, filesize("input.txt"));
fclose($inputFile);

// - probelm solving

preg_match_all("/mul\([\d]+,[\d]+\)/", $input, $matches);
// preg_match_all puts everything into the 0th index of the array, so thats why I use $matches[0]
foreach ($matches[0] as $match) {
    $digits = [];
    preg_match_all("/\d+/", $match, $digits);
    // preg_match_all once again puts everything into the 0th index of the array
    // after that I get the first and second digits for the multiplication and add them to $result
    $result += (int)$digits[0][0] * (int)$digits[0][1];
}

echo $result;
