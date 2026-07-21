<?php

$preco = 200;
$desconto = $preco * 0.10;
$final = $preco - $desconto;

echo "Valor final: $final" . PHP_EOL;
var_dump($final);

?>