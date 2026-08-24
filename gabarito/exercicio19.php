<?php

$primeiro = readline("Primeiro texto: ");
$segundo = readline("Segundo texto: ");
echo "Antes: $primeiro | $segundo" . PHP_EOL;
$temporario = $primeiro;
$primeiro = $segundo;
$segundo = $temporario;
echo "Depois: $primeiro | $segundo" . PHP_EOL;
