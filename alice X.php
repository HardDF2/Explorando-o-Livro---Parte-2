<?php
$url = "https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt";

$texto = file_get_contents($url);

$quantidade = substr_count($texto, "Alice");

echo '"Alice" aparece ' . $quantidade . ' vezes';
?>
