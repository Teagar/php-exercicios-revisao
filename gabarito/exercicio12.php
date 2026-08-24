<?php

foreach ([0, 1, "", "PHP", null] as $valor) {
    echo var_export($valor, true) . " => " . var_export((bool) $valor, true) . PHP_EOL;
}
