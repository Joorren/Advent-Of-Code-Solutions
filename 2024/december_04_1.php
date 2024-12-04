<?php

$file = array_map('str_split', file('./files/december_04_1.csv'));
$total = 0;

for ($y = 0; $y < count($file); $y++) {
    for ($x = 0; $x < count($file[$y]); $x++) {
        // Horizontal Backwards
        if ($x >= 3) {
            if (
                $file[$y][$x] === 'X'
                && $file[$y][$x - 1] === 'M'
                && $file[$y][$x - 2] === 'A'
                && $file[$y][$x - 3] === 'S'
            ) {
                $total++;
            }
        }

        // Horizontal Forwards
        if ($x <= count($file[$y]) - 4) {
            if (
                $file[$y][$x] === 'X'
                && $file[$y][$x + 1] === 'M'
                && $file[$y][$x + 2] === 'A'
                && $file[$y][$x + 3] === 'S'
            ) {
                $total++;
            }
        }

        // Vertical Backwards
        if ($y >= 3) {
            if (
                $file[$y][$x] === 'X'
                && $file[$y - 1][$x] === 'M'
                && $file[$y - 2][$x] === 'A'
                && $file[$y - 3][$x] === 'S'
            ) {
                $total++;
            }
        }

        // Vertical Forwards
        if ($y <= count($file) - 4) {
            if (
                $file[$y][$x] === 'X'
                && $file[$y + 1][$x] === 'M'
                && $file[$y + 2][$x] === 'A'
                && $file[$y + 3][$x] === 'S'
            ) {
                $total++;
            }
        }

        // Diagonal Upwards Left
        if ($x >= 3 && $y >= 3) {
            if (
                $file[$y][$x] === 'X'
                && $file[$y - 1][$x - 1] === 'M'
                && $file[$y - 2][$x - 2] === 'A'
                && $file[$y - 3][$x - 3] === 'S'
            ) {
                $total++;
            }
        }

        // Diagonal Upwards Right
        if ($x <= count($file[$y]) - 4 && $y >= 3) {
            if (
                $file[$y][$x] === 'X'
                && $file[$y - 1][$x + 1] === 'M'
                && $file[$y - 2][$x + 2] === 'A'
                && $file[$y - 3][$x + 3] === 'S'
            ) {
                $total++;
            }
        }

        // Diagonal Downwards Left
        if ($x >= 3 && $y <= count($file) - 4) {
            if (
                $file[$y][$x] === 'X'
                && $file[$y + 1][$x - 1] === 'M'
                && $file[$y + 2][$x - 2] === 'A'
                && $file[$y + 3][$x - 3] === 'S'
            ) {
                $total++;
            }
        }

        // Diagonal Downwards Right
        if ($x <= count($file[$y]) - 4 && $y <= count($file) - 4) {
            if (
                $file[$y][$x] === 'X'
                && $file[$y + 1][$x + 1] === 'M'
                && $file[$y + 2][$x + 2] === 'A'
                && $file[$y + 3][$x + 3] === 'S'
            ) {
                $total++;
            }
        }
    }
}

echo $total;