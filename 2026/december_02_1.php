<?php

$csv = array_map(fn($line) => str_getcsv($line, ',', '"', '\\'), file('./files/december_02_1.csv'));

$steps = 0;
$order = ['r' => 0, 'o' => 1, 'y' => 2, 'g' => 3, 'b' => 4, 'v' => 5];
$prev = 0;

foreach (str_split($csv[0][0]) as $letter) {
    $steps += ($prev < $order[$letter]) ? ($order[$letter] - $prev) : (6-$prev+$order[$letter]);
    $prev = $order[$letter];
}

echo "Total: $steps";
