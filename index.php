<?php
    session_start();
    
    $_SESSION["username"] = "Gość";
    if (isset($_SESSION["username"])) {
        echo "Zalogowany jako: " . $_SESSION["username"];
    }

    $wszystkie_pytania = [
        "filmy" => [
            "Kto zagrał głównego bohatera w 'Matrixie'?" => "Keanu Reeves",
            "Jaki film zdobył Oscara w 2020 roku?" => "Parasite",
            "Kim jest Tony Stark?" => "Iron Man",
            "W jakiej serii filmów występuje postać Anakin Skywalker?" => "Gwiezdne Wojny",
            "Kto wyreżyserował 'Pulp Fiction'?" => "Quentin Tarantino",
            "Kto był pierwszym ghostfacem w filmie 'Krzyk''?" => "Stu Macher",
            "W którym roku wyszedł pierwszy 'James Bond'?" => "1962",
            "Jaki to gatunek 'Star Treka'?" => "Sci-Fi",
            "Kto grał Jacka Sparrowa?" => "Johnny Depp",
            "Jaka to francuska komedia z 1998 roku?" => "Amelie"
        ],
        "geografia" => [
            "Jaka jest stolica Polski?" => "Warszawa",
            "Najdłuższa rzeka na świecie?" => "Amazonka",
            "Kontynent z największą liczbą krajów?" => "Afryka",
            "Stolica Japonii?" => "Tokio",
            "Które morze jest najgłębsze?" => "Spokojny",
            "Największa pustynia na świecie?" => "Antarktyczna",
            "Stolica Brazylii?" => "Brasilia",
            "Które państwo ma największą powierzchnię?" => "Rosja",
            "Najwyższy szczyt świata?" => "Everest",
            "W której części Europy jest Włochy?" => "Południowa"
        ],
        "historia" => [
            "Kto odkrył Amerykę?" => "Krzysztof Kolumb",
            "W którym roku upadł Mur Berliński?" => "1989",
            "Kto był pierwszym prezydentem USA?" => "George Washington",
            "Kiedy rozpoczęła się II wojna światowa?" => "1939",
            "Kto wynalazł druk?" => "Johannes Gutenberg",
            "Stolica Cesarstwa Rzymskiego?" => "Rzym",
            "Kto napisał 'Wojnę i pokój'?" => "Leo Tołstoj",
            "W którym roku nastąpiła rewolucja francuska?" => "1789",
            "Kto był faraonem w czasach budowy Wielkiej Piramidy?" => "Cheops",
            "Kto otworzył drogę do Indii wokół Przylądka Dobrej Nadziei?" => "Bartłomiej Diaz"
        ],
        "wiedza" => [
            "Ile ma sekund w jednej minucie?" => "60",
            "Jaki symbol chemiczny ma tlen?" => "O",
            "Ile jest dni w roku przestępnym?" => "366",
            "Kto napisał 'Pan Tadeusz'?" => "Adam Mickiewicz",
            "Jaka planeta jest najbliższa Słońcu?" => "Merkury",
            "Ile kolorów ma tęcza?" => "7",
            "Jaki to pierwiastek Au?" => "Złoto",
            "Kto wymyślił lampę elektryczną?" => "Thomas Edison",
            "Ile jest stron w standardowej książce A5?" => "Zależy",
            "Jaki to związek H2O?" => "Woda"
        ]
    ];

    // ROZPOCZĘCIE RUNDY
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["get_category"])) {
        $category = strtolower($_POST['category']);

        if (empty($category)) {
            echo "<br>Nie wybrano kategorii";
        } elseif (!isset($wszystkie_pytania[$category])) {
            echo "<br>Kategoria nie istnieje";
        } else {
            if (count($wszystkie_pytania[$category]) < 10) {
                echo "<br>Kategoria nie posiada 10 pytań";
            }

            if (empty($wszystkie_pytania)) {
                echo "<br>Wystąpił błąd";
            }

            echo "<br>";
            $losowa_liczbe_z_kategorii = rand(0, count($wszystkie_pytania[$category]) - 1);
            $pytanie = array_keys($wszystkie_pytania[$category])[$losowa_liczbe_z_kategorii];
            $poprawna_odpowiedz = array_values($wszystkie_pytania[$category])[$losowa_liczbe_z_kategorii];

            $_SESSION["aktualne_pytanie"] = $pytanie;
            $_SESSION["poprawna_odpowiedz"] = $poprawna_odpowiedz;

            echo $pytanie;
        }
    }

    // SPRAWDZANIE ODPOWIEDZI
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["submit_ans"])) {
        $ans = strtolower(trim($_POST['answer']));

        if (isset($_SESSION["poprawna_odpowiedz"])) {
            $wartosc_klucza = strtolower($_SESSION["poprawna_odpowiedz"]);

            if ($ans == $wartosc_klucza) {
                echo "<br>Poprawnie";
            } else {
                echo "<br>Źle! Poprawna odpowiedź to: " . $_SESSION["poprawna_odpowiedz"];
            }
        } else {
            echo "<br>Najpierw wybierz kategorię i wylosuj pytanie!";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App 🧠</title>
</head>
<body>
    <section id='glowne'>
        <h1>Quiz 🧠</h1>

        <form action="index.php" method="POST">
            <label for="category">
                Kategoria:
                <select name="category" id="category">
                    <?php
                        foreach(array_keys($wszystkie_pytania) as $cat){
                            echo "<option value=$cat>$cat</option>";
                        }
                    ?>
                </select>
            </label>
            <button name="get_category">Wyslij Kategorie</button>
        </form>

        <form action="index.php" method="POST">
            <label for="answer">
                <input type="text" name="answer" id="answer">
            </label>
            <button name="submit_ans">Wyślij odpowiedz</button>
        </form>
    </section>
</body>
</html>
