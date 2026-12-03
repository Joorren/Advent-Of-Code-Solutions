<?php

$csv = array_map(fn($line) => str_getcsv($line, ',', '"', '\\'), file('./files/december_01_1.csv'));

$arr = [];

foreach ($csv as $key => $line) {
    if (!array_key_exists($line[0], $arr)) {
        $arr[$line[0]] = 0;
    }
    $arr[$line[0]]++;
}

arsort($arr);
$keys = array_keys($arr);

echo "3 top IDs: $keys[0], $keys[1], $keys[2]";
echo "\r\nTotal: " . ($keys[0] * $keys[1] * $keys[2]);