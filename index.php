<?php
echo "Sistema de notas!<br>"; 
echo "Revisão de PHP<br>";
$nome = "Ana";
$nota = 7;

if ($nota >= 6){
    echo "Status: $nome está Aprovado(a)<br>";
} else {
    echo "Status: $nome está Reprovado(a)<br>";
}


for ($i = 1; $i <= 3; $i++){
    echo "Rodada $i<br>";
}


?>