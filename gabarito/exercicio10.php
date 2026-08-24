<?php

$idade = 20;
$temAutorizacao = true;
$acessoPermitido = $idade >= 18 && $temAutorizacao;
echo "Acesso permitido: " . var_export($acessoPermitido, true) . PHP_EOL;
