<?php

$file = "despesas.json";

$despesas = file_exists($file)
    ? json_decode(file_get_contents($file), true)
    : [];

echo "Descrição: ";
$descricao = trim(fgets(STDIN));

echo "Valor: ";
$valor = floatval(fgets(STDIN));

$despesas[] = [
    "descricao" => $descricao,
    "valor" => $valor,
    "data" => date("Y-m-d")
];

file_put_contents($file, json_encode($despesas, JSON_PRETTY_PRINT));

echo "Despesa salva!\n";
