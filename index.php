<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>Zgłoszenia wydarzeń</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <?php
    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "zgloszenie";

    $conn = mysqli_connect($server, $username, $password, $database);

    if (!$conn) {
        die("Błąd połączenia z bazą");
    }
    ?>

    <header>
        <h1>Zgłoszenia wydarzeń</h1>
    </header>

    <main>
        <section id="lewa">

            <h2>Personel</h2>

            <form method="post">
                <p>Wybierz opcję:</p>

                <label>
                    <input type="checkbox" name="checkbox_1" value="Policjant">
                    Policjant
                </label><br>

                <label>
                    <input type="checkbox" name="checkbox_2" value="Ratownik">
                    Ratownik
                </label><br><br>

                <button type="submit" name="pokaz">Pokaż</button><br><br>
            </form>

            <table border="1">
                <tr>
                    <th>Id</th>
                    <th>Imię</th>
                    <th>Nazwisko</th>
                </tr>

                <?php
                if (isset($_POST['pokaz'])) {

                    if (isset($_POST['checkbox_1'])) {
                        $b = mysqli_query(
                            $conn,
                           "SELECT id, imie, nazwisko FROM personel WHERE status='Policjant'"
                        ); 
                        while ($t = mysqli_fetch_row($b)) {
                            echo "<tr><td>$t[0]</td><td>$t[1]</td><td>$t[2]</td></tr>";
                        }
                    }

                    if (isset($_POST['checkbox_2'])) {
                        $c = mysqli_query(
                            $conn,
                            "SELECT id, imie, nazwisko FROM personel WHERE status='Ratownik'"
                        );
                        while ($t = mysqli_fetch_row($c)) {
                            echo "<tr><td>$t[0]</td><td>$t[1]</td><td>$t[2]</td></tr>";
                        }
                    }
                }
                ?>
            </table>
        </section>


        <section id="prawa">

            <h2>Nowe zgłoszenie</h2>

            <form method="post">
                <label>Wybierz id osoby z listy:</label><br>
                <input type="number" name="osoba" required><br><br>

                <button type="submit" name="dodaj">Dodaj zgłoszenie</button>
            </form>

            <?php

            if (isset($_POST['dodaj'])) {
                $osoba = $_POST['osoba'];

                $sql = "INSERT INTO zgloszenia_rejestr VALUES (NULL, CURDATE(), $osoba, 1)";
                mysqli_query($conn, $sql);

                echo "Dodano zgłoszenie";
            }

            ?>
            <h3>Nowe zgłoszenia</h3>
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: D.Dem</p>
    </footer>

</body>

</html>