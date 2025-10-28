<?php
//Fogadja a felhasználó kérését, feldolgozza azt, és az adatok vagy a View segítségével válaszol a kliensnek.
//Közvetlenül fogja használni: felhasználó beír valamit a főoldalra, ezt a GET paraméter listából kiszedi, hogy melyik aloldal töltsön be.


//össze köti a csvKezelőt és a fooldalt

include_once("../model/csvKezeloClass.php");

function fooldalView():void{ // itt a mátrix létrehozása azt eredményezte, hogy a főoldal már fogja tudni mi az a mátrix.
    $matrix = csvKiolvasasa();
    include_once("../view/fooldal.php");
}

function rolunkView():void{
    include_once("../view/rolunk.php");
}

function errorView():void{
    include_once("../view/error.php");
}

function main():void{ //ez a main fogja az összes folyamatot végre hajtani.
    if(array_key_exists("aloldal", $_GET)){ //aloldal nevű kulcsot keressük
        $aloldal = $_GET["aloldal"]; //a getből kinyert aloldal
    }
    else{
        $aloldal = "fooldal"; //ha nincs a getbe kulcs, akkor autómatikusan a fooldalra megy(ha a felhasználó nem adta hova akar menni, akkor aut.)
    }

    switch($aloldal){ //érték szerinti több irányú elágazás alapján ahol azb aoldalt veszem alapul:
        case "fooldal":
            fooldalView();
            break;

        case "rolunk":
            rolunkView();
            break;

        default: //
            errorView();
            break;
    }
}

main(); // meghívás
