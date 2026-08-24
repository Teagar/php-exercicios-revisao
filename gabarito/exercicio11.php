<?php

$valores = ["PHP", 8, 8.3, true];
foreach ($valores as $valor) {
    echo var_export($valor, true) . " - " . gettype($valor) . PHP_EOL;
}
