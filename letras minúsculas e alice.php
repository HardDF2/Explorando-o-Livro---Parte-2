<?php

$url = "https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt";

$texto = file_get_contents($url);

$textoMinusculo = mb_strtolower($texto, "UTF-8");

$palavra = "alice";

$quantidade = substr_count($textoMinusculo, $palavra);

echo "<h2>Texto completo em letras minúsculas:</h2>";

echo "<pre>";
echo $textoMinusculo;
echo "</pre>";

echo "<h2>Resultado da pesquisa:</h2>";

echo '"alice" aparece ' . $quantidade . ' vezes.';

