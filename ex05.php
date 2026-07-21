<?php

$guerreiro = [
    "nome" => "Conan",
    "vida" => 100,
    "forca" => 15
];

$dano = ($guerreiro["forca"] + $guerreiro["vida"]) ** 2;

echo "Dano crítico: " . $dano;

?>