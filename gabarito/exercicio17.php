<?php

$quilometros = (float) readline("Distância em quilômetros: ");
echo "Metros: " . ($quilometros * 1000) . PHP_EOL;
echo "Centímetros: " . ($quilometros * 100000) . PHP_EOL;
