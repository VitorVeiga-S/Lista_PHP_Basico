<?php
$notas = [3, 5, 7, 8, 9];

$soma = 0;
$maiorNota = $notas[0];
$menorNota = $notas[0];

// Somar as notas
foreach ($notas as $nota) {
    $soma += $nota; 

// Ver qual é a maior e menor nota dentre os 5 alunos
    if ($nota > $maiorNota) {
        $maiorNota = $nota;
    }

    if ($nota < $menorNota) {
        $menorNota = $nota;
    }
}

// Calcular a media
$mediaTurma = $soma / count($notas);

// Exibir o Resultado
echo "Média dos 5 alunos: " . number_format($mediaTurma, 1, ',') . "<br>";
echo "Maior nota entre os 5 alunos: $maiorNota" . "<br>";
echo "Menor nota entre os 5 alunos: $menorNota" . "<br>";

?>