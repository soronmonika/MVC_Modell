<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fooldal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <?php include_once("parts/navbar.html"); ?>

<!-- View: Felelős az adatok felhasználóbarát, vizuális megjelenítéséért. -->


    <div class="container my-4">
        <div class="row">
            <div class="col-12">
                <h1>Fooldal</h1>

                <!--Bootstrap táblázat: -->
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Rendszam</th>
                            <th>Gyarto</th>
                            <th>Tipus</th>
                            <th>Evjarat</th>
                            <th>Hengerurtartalom</th>
                            <th>Megjegyzes</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            for($i = 0; $i < count($matrix); $i++){ //első indexe a mátrixnak
                                print("<tr>");

                                for($j = 0; $j < count($matrix[$i]); $j++){ //2.indexe a mátrixnak
                                    print("<td>" . $matrix[$i][$j] . "</td>");
                                }

                                print("</tr>");
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include_once("parts/footer.html"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</body>

</html>
