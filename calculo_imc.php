<?php
// Receber os dados do formulário via POST
$nome = $_POST['nome'];
$idade = $_POST['idade'];
$altura = str_replace(",", ".", $_POST['altura']);  
$peso = $_POST['peso'];

// Calcular o IMC
$imc = $peso / ($altura * $altura);
$imc = number_format($imc, 2, ',', '.'); // formatar com 2 casas decimais

// Mostrar o resultado
echo "<h2>Resultado do IMC</h2>";
echo "$nome você está com $idade anos e seu IMC é: $imc";

// Classificação do IMC
if ($imc < 18.5) {
    echo "<p>Situação: Abaixo do peso</p>";
} elseif ($imc >= 18.5 && $imc < 24.9) {
    echo "<p>Situação: Peso normal</p>";
} elseif ($imc >= 25 && $imc < 29.9) {
    echo "<p>Situação: Sobrepeso</p>";
} elseif ($imc >= 30 && $imc < 39.9) {
    echo "<p>Situação: Obesidade</p>";
} else {
    echo "<p>Situação: Obesidade Grave</p>";
}

?>