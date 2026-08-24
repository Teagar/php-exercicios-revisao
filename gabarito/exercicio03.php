<?php

$produto = "Caderno";
$quantidade = 3;
$precoUnitario = 12.50;
echo "Produto: $produto" . PHP_EOL . "Quantidade: $quantidade" . PHP_EOL . "Preço unitário: R$ " . number_format($precoUnitario, 2, ',', '.') . PHP_EOL;
