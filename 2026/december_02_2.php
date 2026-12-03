<?php

$csv = array_map(fn($line) => str_getcsv($line, ',', '"', '\\'), file('./files/december_02_1.csv'));

$steps = 0;
$newString = '';
$order = ['r' => 0, 'o' => 1, 'y' => 2, 'g' => 3, 'b' => 4, 'v' => 5];
$prev = 0;
$letterCount = ['r' => 0, 'o' => 0, 'y' => 0, 'g' => 0, 'b' => 0, 'v' => 0];

foreach (str_split($csv[0][0]) as $letter) {
    $letterCount[$letter]++;
}

// Hardcoded answer fails when at least 1 letter is empty
// TODO: find solution around hardcoded answer
echo "Total: " . (($letterCount['r']*6) + 5 + (($letterCount['v']-1)*6) + 5 + (($letterCount['b']-1)*6) + 5 + (($letterCount['g']-1)*6) + 5 + (($letterCount['y']-1)*6) + 5 + (($letterCount['o']-1)*6));
