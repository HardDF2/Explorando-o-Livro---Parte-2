<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");


print("O livro tem " . strlen($livro) / 1024 . " kilobytes \n\n");

print("O livro tem " . mb_strlen($livro) . " caracteres \n\n");

print ("O livro tem " . substr_count($livro, " ") + 1 . " palavras \n\n");
//aquantidade de bytes e a quantidade de caractere são diferentes porque os caracteres podem ocupar mais de um byte para serem armazenados
