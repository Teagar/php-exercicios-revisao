<?php

$produto = trim(readline("Produto: "));
$quantidade = (int) readline("Quantidade: ");
$preco = (float) readline("Preço unitário: ");
$subtotal = $quantidade * $preco;
$imposto = $subtotal * 0.08;
$total = $subtotal + $imposto;
echo "Produto: $produto" . PHP_EOL;
echo "Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . PHP_EOL;
echo "Imposto: R$ " . number_format($imposto, 2, ',', '.') . PHP_EOL;
echo "Total: R$ " . number_format($total, 2, ',', '.') . PHP_EOL;
