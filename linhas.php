<?php

$url = "https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt";

$conteudo = file_get_contents($url);

$total = substr_count($conteudo, "\n");

echo "Total de quebras de linha: " . $total;

