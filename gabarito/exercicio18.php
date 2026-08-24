<?php

$nota1 = (float) readline("Nota 1: ");
$nota2 = (float) readline("Nota 2: ");
$nota3 = (float) readline("Nota 3: ");
$media = ($nota1 + $nota2 + $nota3) / 3;
echo "Média: " . number_format($media, 2, ',', '.') . PHP_EOL;
echo "Média >= 7: " . var_export($media >= 7, true) . PHP_EOL;
