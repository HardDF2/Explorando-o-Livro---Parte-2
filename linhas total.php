<?php
$url = "https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt";

$texto = file_get_contents($url);

$linhas = substr_count($texto, "\n");

echo "O livro possui $linhas linhas.";
?>
