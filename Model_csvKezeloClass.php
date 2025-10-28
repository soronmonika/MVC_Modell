<?php

// Kezeli az adatokkal kapcsolatos logikát és az adatbázist.

function csvKiolvasasa():array{
    $tomb = file("../autokFejlecNelkul.csv");  //mátrixba fog betöltődni ||
    $matrix = [];

    for($i = 0; $i < count($tomb); $i++){ // a tömbön végig megyek a cíklussal
        $matrix[] = explode(";", $tomb[$i]); //a soron kövezetett i elemet felrobbantom ; keresztül.
    }

    return $matrix;
}
