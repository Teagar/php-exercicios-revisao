<?php

$a = 10;
$b = 10.0;
foreach ([">" => $a > $b, "<" => $a < $b, ">=" => $a >= $b, "<=" => $a <= $b, "==" => $a == $b, "===" => $a === $b] as $operador => $resultado) {
    echo "$operador: " . var_export($resultado, true) . PHP_EOL;
}
