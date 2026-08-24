<?php

$a = (float) readline("Primeiro número: ");
$b = (float) readline("Segundo número: ");
echo "Soma: " . number_format($a + $b, 2, ',', '.') . PHP_EOL;
