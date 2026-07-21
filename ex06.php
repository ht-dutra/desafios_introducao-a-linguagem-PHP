<?php

define("NOME_AGENCIA", "Agencia");

$marcas = ["Simonetti", "Samsung", "Red Bull"];

$totalInfluenciadores = 4;
$receitaTotal = 10000;
$taxaAgencia = 0.20;
$caixasBrindes = 25;
$nota = 5;

$parteAgencia = $receitaTotal * $taxaAgencia;
$cadaUmRecebe = ($receitaTotal - $parteAgencia) / $totalInfluenciadores;
$sobra = $caixasBrindes % $totalInfluenciadores;
$viral = $nota ** 2;

echo 'Lembrete: A $receitaTotal bruta não é o seu lucro final!' . PHP_EOL;

echo "Relatório da agência: " . NOME_AGENCIA . PHP_EOL;

echo "Receita Total: R$ $receitaTotal" . PHP_EOL;
echo "Valor retido pela agência: R$ $parteAgencia" . PHP_EOL;
echo "Cada influenciador recebe: R$ $cadaUmRecebe" . PHP_EOL;
echo "Sobra de caixas de brindes: $sobra" . PHP_EOL;
echo "Potencial Viral: $viral" . PHP_EOL;

var_dump($marcas);

?>