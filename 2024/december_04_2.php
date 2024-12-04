<?php

$file = array_map('str_split', file('./files/december_04_1.csv'));
$total = 0;

for ($y = 0; $y < count($file); $y++) {
    for ($x = 0; $x < count($file[$y]); $x++) {
        if ($x >= 1 && $y >= 1 && $x <= count($file[$y]) - 2 && $y <= count($file) - 2) {
            if (
                $file[$y][$x] === 'A'
                && (
                    (
                        $file[$y - 1][$x - 1] === 'M'
                        && $file[$y + 1][$x - 1] === 'M'
                        && $file[$y - 1][$x + 1] === 'S'
                        && $file[$y + 1][$x + 1] === 'S'
                    )
                    || (
                        $file[$y - 1][$x - 1] === 'S'
                        && $file[$y + 1][$x - 1] === 'S'
                        && $file[$y - 1][$x + 1] === 'M'
                        && $file[$y + 1][$x + 1] === 'M'
                    )
                    || (
                        $file[$y - 1][$x - 1] === 'M'
                        && $file[$y + 1][$x - 1] === 'S'
                        && $file[$y - 1][$x + 1] === 'M'
                        && $file[$y + 1][$x + 1] === 'S'
                    )
                    || (
                        $file[$y - 1][$x - 1] === 'S'
                        && $file[$y + 1][$x - 1] === 'M'
                        && $file[$y - 1][$x + 1] === 'S'
                        && $file[$y + 1][$x + 1] === 'M'
                    )
                )
            ) {
                $total++;
            }

        }
    }
}

echo $total;