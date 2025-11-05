<?php
// ===============================
//  PROYECTO: LAS CABRAS DE SATURNO
// ===============================
//
// Contexto: La colonia Capra Majoris, en los anillos de Saturno,
// ha sido impactada por bolas de queso ardiente procedentes del
// cinturón de Meteorquesos. Este programa ayudará a los técnicos
// a analizar los daños y calcular las pérdidas (y ganancias).
//
// Simbología del mapa ($capraMajoris):
// "0" -> terreno rocoso
// "~" -> atmósfera de metano
// "C" -> zona habitada (corrales de cabras)
//
// Los impactos se almacenan en el array $impacts
// como coordenadas [fila, columna].
//
// =========================================
// MAPA ORIGINAL DE CAPRA MAJORIS
// =========================================

$capraMajoris = [
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', 'C', '0', 'C', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', 'C', 'C', 'C', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '0', '0', '0', 'C', '0', 'C', 'C', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '0', '0', 'C', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '0', 'C', '0', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', 'C', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', 'C', 'C', '0', '0', 'C', '0', '0', '0', '~', '~', '~'],
    ['~', '~', '~', '~', '0', 'C', 'C', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', '0', '0', '0', '0', '0', 'C', '0', 'C', '0', '0', '0', '~'],
    ['~', '~', '~', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '0', '0', '0', '0', 'C', '0', '0', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~']
];

// Coordenadas [fila, columna] de los impactos de queso
$impacts = [
    [20, 4],
    [2, 13],
    [13, 12],
    [3, 17],
    [2, 13],
    [5, 19],
    [6, 18],
    [5, 2],
    [20, 13],
    [9, 7],
    [5, 9],
    [15, 16],
    [16, 13],
    [16, 9],
    [16, 0],
    [3, 19],
    [19, 8],
    [1, 16],
    [18, 4],
    [21, 23],
    [7, 17],
    [22, 15],
    [21, 6],
    [14, 8],
    [12, 23],
    [7, 7],
    [22, 4],
    [3, 21],
    [2, 3],
    [8, 11],
    [0, 4],
    [7, 21],
    [11, 4],
    [7, 15],
    [6, 17],
    [5, 19],
    [4, 19],
    [4, 7],
    [23, 21],
    [15, 20],
    [2, 9],
    [21, 2],
    [1, 13],
    [7, 10],
    [21, 5],
    [13, 17],
    [2, 14],
    [11, 14],
    [22, 17],
    [18, 22],
    [2, 23],
    [3, 1],
    [18, 6],
    [17, 12],
    [18, 18],
    [20, 2],
    [3, 14],
    [11, 21],
    [6, 5],
    [6, 2],
    [12, 23],
    [18, 18],
    [21, 6],
    [10, 12],
    [5, 4],
    [16, 19],
    [8, 10],
    [12, 21],
    [15, 1],
    [20, 14],
    [3, 20],
    [6, 19],
    [20, 13],
    [15, 4],
    [10, 2],
    [5, 16],
    [20, 1],
    [12, 13],
    [11, 5],
    [12, 14],
    [8, 3],
    [6, 8],
    [19, 7],
    [16, 9],
    [13, 20],
    [3, 5],
    [1, 0],
    [20, 14],
    [12, 21],
    [12, 16],
    [15, 7],
    [9, 1],
    [1, 18],
    [20, 6],
    [8, 6],
    [22, 1],
    [10, 22],
    [19, 19],
    [7, 16],
    [8, 8]
];

//Función para mostrar el mapa original
function mostrarMapa($array) {
    foreach ($array as $fila) {
        foreach ($fila as $columna) {
            echo $columna . ' ';
        }
        echo "<br>";
    }
}

    //Función para aplicar el mapa con los impactos 
    function aplicarImpactos($mapa, $impactos) {
    foreach ($impactos as $impacto) {
        $fila = $impacto[0];
        $columna = $impacto[1];

    // Donde haya una cabra ('C') la convertimos en 'Q'
    if ($mapa[$fila][$columna] == 'C') {
    $mapa[$fila][$columna] = 'Q';
    } else {
        
    }
    }
    return $mapa;
    }

    function contarCabrasAfectadas($mapa) {
    $totalCabras = 0;

    // Recorremos cada fila
    foreach ($mapa as $fila) {
        // Recorremos cada columna
        foreach ($fila as $columna) {
            if ($columna == 'Q') {
                $totalCabras += 3000; // Cada Q representa 3000 cabras
            }
        }
    }

    return $totalCabras;
}

    function aplicarImpactosAvanzado($mapa, $impactos) {
    foreach ($impactos as $impacto) {
        $fila = $impacto[0];
        $columna = $impacto[1];

        if ($mapa[$fila][$columna] == 'C') {
            $mapa[$fila][$columna] = 'Q';  // corral afectado
        } else if ($mapa[$fila][$columna] == '0') {
            $mapa[$fila][$columna] = 'X';  // roca afectada
        } else if ($mapa[$fila][$columna] == '~') {
            $mapa[$fila][$columna] = 'S';  // atmósfera afectada
        }
    }

    return $mapa;
}

    function calcularDanoTotal($mapa) {
    $danoTotal = 0;

    foreach ($mapa as $fila) {
        foreach ($fila as $columna) {
            if ($columna == 'Q') {
                $danoTotal += 250000; // zona habitada (corrales)
            } else if ($columna == 'X') {
                $danoTotal += 75000;  // terreno rocoso
            }
            // Si es 'S' o cualquier otro símbolo, no suma nada
        }
    }

    return $danoTotal;
}

    // Cuenta toda la atmósfera no afectada (~)
    function contarAtmosferaTotal($mapa) {
    $total = 0;

    foreach ($mapa as $fila) {
        foreach ($fila as $columna) {
            if ($columna == '~') {
                $total++;
            }
        }
    }

    return $total;
}

    // Cuenta la atmósfera afectada (S)
    function contarAtmosferaAfectada($mapa) {
    $afectada = 0;

    foreach ($mapa as $fila) {
        foreach ($fila as $columna) {
            if ($columna == 'S') {
                $afectada++;
            }
        }
    }

    return $afectada;
}

    function calcularRecaudacion($mapa) {

    $totalAtmosfera = contarAtmosferaTotal($mapa);
    $afectadaAtmosfera = contarAtmosferaAfectada($mapa);

        if ($totalAtmosfera == 0) {
        return 0;
    }

        // Kg de peces gaseosos se liberan
        $totalKg = 1000000; // 1000 toneladas * 1000 kg
        $kgLiberados = ($afectadaAtmosfera / $totalAtmosfera) * $totalKg;

        $recaudacion = $kgLiberados * 7;

    return $recaudacion;
}

    // Mostrar mapas y resultados //

    // 1) Mapa original
    echo "<h3> Mapa original de Capra Majoris </h3>";
    mostrarMapa($capraMajoris);

    echo "<hr>";

    // 2) Aplicamos los impactos
    $nuevoMapa = aplicarImpactos($capraMajoris, $impacts);

    // Mapa modificado con los impactos
    echo "<h3> Mapa tras los impactos de queso </h3>";
    mostrarMapa($nuevoMapa);

    echo "<hr>";

    // 3) Llamamos a la función con el mapa modificado
    $cabrasAfectadas = contarCabrasAfectadas($nuevoMapa);

    // Cada cabra necesita 10 ml que es igual 0.01 litros
    $litrosDesodorante = ($cabrasAfectadas * 10) / 1000;

    // Muestra cabras afectadas y litros de desodorante anticheddar
    echo "<h3> Cabras afectadas: $cabrasAfectadas</h3>";
    echo "<h3> Litros de desodorante necesarios: $litrosDesodorante L</h3>";

    echo "<hr>";

    // 4) Cambio mapa (letras)
    $nuevoMapa = aplicarImpactosAvanzado($capraMajoris, $impacts);

    mostrarMapa($nuevoMapa);

    echo "<hr>";

    // 5) Daño total estimado en terreno rocoso y habitada
    $mapaFinal = aplicarImpactosAvanzado($capraMajoris, $impacts);
    $dano = calcularDanoTotal($mapaFinal);

    echo "<h3> Coste total de limpieza: " . $dano . "€" . "</h3>";

    echo "<hr>";

    // 6) Presenta total atmósfera presente y afectada (casillas = km²)

    $totalAtmosfera = contarAtmosferaTotal($nuevoMapa);
    $afectadaAtmosfera = contarAtmosferaAfectada($nuevoMapa);

    echo "<h3>Total de atmósfera: $totalAtmosfera km²</h3>";
    echo "<h3>Atmósfera afectada: $afectadaAtmosfera km²</h3>";

    echo "<hr>";

    // 7) Recaudación
    $recaudacion = calcularRecaudacion($nuevoMapa); // mapa final con S, X, Q...
    $diferencia = $recaudacion - $dano; // $danio es el coste que calculaste antes

    echo "<h3>Recaudación ONG Cocineros Cósmicos: " . number_format($recaudacion, 0, ',', '.') . " €</h3>";
    echo "<h3>Daños netos estimados: " . number_format(abs($diferencia), 0, ',', '.') . " €</h3>";
?>