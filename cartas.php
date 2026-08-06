<?php

class Carta
{
    public $numero;
    public $nome;

    public function __construct($numero, $nome)
    {
        $this->numero = $numero;
        $this->nome = $nome;
    }
}

$baralho = [];

$baralho[] = new Carta(1, "Ás de Copas");
$baralho[] = new Carta(2, "Dois de Espadas");
$baralho[] = new Carta(3, "Três de Ouros");
$baralho[] = new Carta(4, "Quatro de Paus");
$baralho[] = new Carta(5, "Cinco de Copas");
$baralho[] = new Carta(6, "Seis de Espadas");
$baralho[] = new Carta(7, "Sete de Ouros");

$cartaSorteada = $baralho[array_rand($baralho)];

echo "=========================================\n";
echo "      JOGO DE ADIVINHAÇÃO DA CARTA\n";
echo "=========================================\n\n";

echo "Cartas disponíveis:\n\n";

foreach ($baralho as $carta)
{
    echo "Numero: " . $carta->numero . " - " . $carta->nome . "\n";
}

$pontos = 100;
$tentativas = 0;

while (true)
{
    $palpite = readline("\nDigite o número da carta (0 para desistir): ");

    if ($palpite == 0)
    {
        echo "\nVocê desistiu!\n";
        echo "A carta era: " . $cartaSorteada->nome . " (Número " . $cartaSorteada->numero . ")\n";
        break;
    }

    $tentativas++;

    if ($palpite == $cartaSorteada->numero)
    {
        echo "\nPARABÉNS! Você acertou!\n";
        echo "Carta: " . $cartaSorteada->nome . "\n";
        echo "Tentativas: " . $tentativas . "\n";
        echo "Pontuação: " . $pontos . "\n";
        break;
    }

    echo "Você errou! Tente novamente.\n";
    $pontos -= 10;
    if ($pontos < 0) {
        $pontos = 0;
    }
}