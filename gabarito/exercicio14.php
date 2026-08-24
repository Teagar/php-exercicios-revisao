<?php

$valores = [(int) "42", (float) "3.75", (bool) 0, (string) 99];
foreach ($valores as $valor) {
    echo var_export($valor, true) . " - " . gettype($valor) . PHP_EOL;
}
