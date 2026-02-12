<?php
// Função para gerar 15 números aleatórios de 1 a 25 sem repetições
function sorteio() {
    $array = [];
    while (count($array) < 15) {
        $numero = rand(1, 25); // Gera um número aleatório entre 1 e 25
        if (!in_array($numero, $array)) {
            $array[] = $numero; // Adiciona o número ao array se não estiver presente
        }
    }
    return $array; // Retorna o array de números sorteados
}

// Sorteia os números para o sorteio e o jogador
$numeros_sorteados = sorteio();
$numeros_do_jogador = sorteio();

// Calcula a quantidade de acertos
$numeros_corretos = array_intersect($numeros_sorteados, $numeros_do_jogador); // array_intersect retorna um array com os valores em comum
$qtd_acertos = count($numeros_corretos);

// Impressão na tela
echo "Números sorteados: ";
echo implode(", ", $numeros_sorteados); // Usa implode para transformar o array em uma string
echo "<br>";

echo "Números escolhidos pelo jogador: ";
echo implode(", ", $numeros_do_jogador); // Usa implode para transformar o array em uma string
echo "<br>";

echo "Acertos: " . $qtd_acertos;
?>