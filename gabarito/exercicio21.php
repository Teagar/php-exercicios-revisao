<?php

const TAXA_DESCONTO = 0.05;

$cliente = trim(readline("Cliente: "));
$produto = trim(readline("Produto: "));
$preco = (float) readline("Preço unitário: ");
$quantidade = (int) readline("Quantidade: ");
$valorPago = (float) readline("Valor pago: ");
$subtotal = $preco * $quantidade;
$desconto = $subtotal * TAXA_DESCONTO;
$total = $subtotal - $desconto;
$troco = $valorPago - $total;
$pagamentoSuficiente = $valorPago >= $total;
$compraAtacado = $quantidade >= 10;
echo PHP_EOL . "RECIBO - $cliente" . PHP_EOL;
echo "$quantidade x $produto" . PHP_EOL;
echo "Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . PHP_EOL;
echo "Desconto: R$ " . number_format($desconto, 2, ',', '.') . PHP_EOL;
echo "Total: R$ " . number_format($total, 2, ',', '.') . PHP_EOL;
echo "Troco: R$ " . number_format($troco, 2, ',', '.') . PHP_EOL;
echo "Pagamento suficiente: " . var_export($pagamentoSuficiente, true) . PHP_EOL;
echo "Compra de atacado: " . var_export($compraAtacado, true) . PHP_EOL;
