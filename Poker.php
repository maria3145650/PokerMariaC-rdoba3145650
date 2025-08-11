<?php

function repartirCartas() {
    $palos = ["Corazones", "Diamantes", "Tréboles", "Picas"];
    $valores = ["As", "2", "3", "4", "5", "6", "7", "8", "9", "10", "J", "Q", "K"];

    
    $mazo = [];
    foreach ($palos as $palo) {
        foreach ($valores as $valor) {
            $mazo[] = "$valor de $palo";
        }
    }

  
    shuffle($mazo);
    return array_slice($mazo, 0, 5);
}

function mostrarCartas($cartas) {
    echo "Tus cartas son:\n";
    foreach ($cartas as $carta) {
        echo "- $carta\n";
    }
}


function evaluarMano($cartas) {
    $valoresMap = ["As"=>14, "K"=>13, "Q"=>12, "J"=>11, "10"=>10, "9"=>9, "8"=>8, "7"=>7, "6"=>6, "5"=>5, "4"=>4, "3"=>3, "2"=>2];
    $valores = [];
    $palos = [];

    foreach ($cartas as $carta) {
        $partes = explode(" de ", $carta);
        $valores[] = $valoresMap[$partes[0]] ?? intval($partes[0]);
        $palos[] = $partes[1];
    }

    sort($valores);


    $valoresCount = array_count_values($valores);
    $palosCount = array_count_values($palos);

    $esColor = (max($palosCount) == 5);
    $esEscalera = (max($valores) - min($valores) == 4 && count($valoresCount) == 5);

  
    if ($esColor && $esEscalera && max($valores) == 14) {
        echo "Escalera Real\n";
    } elseif ($esColor && $esEscalera) {
        echo "Escalera de Color\n";
    } elseif (in_array(4, $valoresCount)) {
        echo "Póker\n";
    } elseif (in_array(3, $valoresCount) && in_array(2, $valoresCount)) {
        echo "Full House\n";
    } elseif ($esColor) {
        echo "Color\n";
    } elseif ($esEscalera) {
        echo "Escalera\n";
    } elseif (in_array(3, $valoresCount)) {
        echo "Trío\n";
    } elseif (count(array_keys($valoresCount, 2)) == 2) {
        echo "Dos Pares\n";
    } elseif (in_array(2, $valoresCount)) {
        echo "Par\n";
    } else {
        echo "Carta Alta: " . array_search(max($valores), $valoresMap) . "\n";
    }
}

$mano = repartirCartas();
mostrarCartas($mano);
echo "\n";
evaluarMano($mano);
?>
