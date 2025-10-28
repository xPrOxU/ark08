<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smoki</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h2>Poznaj smoki</h2>
    </header>
    <section id="srodek">
        <nav>
            <div id="a">
                Baza
            </div>
            <div id="b">
                Opisy
            </div>
            <div id="c">
                Galeria
            </div>
        </nav>

        <main>
            <section id="one">
                <h3>Baza Smoków</h3>
                <form action="smoki.php" method="POST">
                    <select name="pochodzenie">
                        <?php
                        $db = mysqli_connect("localhost", "root", "", "smoki");
                        $zapytanie = "SELECT DISTINCT pochodzenie FROM smok ORDER BY pochodzenie ASC;";
                        $wynik = mysqli_query($db, $zapytanie);
                        while ($w = mysqli_fetch_array($wynik)) {
                            echo "<option  ='{$w['pochodzenie']}'>{$w['pochodzenie']}</option>";
                        }
                        ?>
                    </select>
                    <button name="submit">Szukaj</button>
                </form>
                <table>
                    <tr>
                        <th>Nazwa</th>
                        <th>Długość</th>
                        <th>Szerokość</th>
                    </tr>
                    <?php
                    if(isset($_POST["submit"]))
                        {
                            $pochodzenie=$_POST['pochodzenie'];
                            $zapytanie2="SELECT nazwa, dlugosc,szerokosc FROM `smok` WHERE pochodzenie ='$pochodzenie' ;"      ;
                            $wynik2=mysqli_query($db,$zapytanie2);
                            while($w2=mysqli_fetch_array($wynik2)){
                                echo"<tr>";
                                echo "<td>".$w2['nazwa']."</td>";
                                echo"<td>".$w2['dlugosc']."</td>";
                                echo"<td>".$w2['szerokosc']."</td>";
                                echo"</tr>";
                            }
                    }


                   mysqli_close($db);
                    ?>
                </table>

            </section>

            <section id="two">
                    <h3>Opisy Smoków</h3>
                    <dl>
                    <dt>Smok czerwony</dt>
                    <dd>Opis</dd>
                    <dt>Smok czerwielkiwony</dt>
                    <dd>Opis</dd>
                    <dt>Skrzydlaty łaciaty</dt>
                    <dd>Opis</dd>
                </dl>
            </section>

            <section id="three">
                    <h3>Galeria</h3>
                <img src="smok1.jpg" alt="Smok czerwony">
                <img src="smok2.jpg" alt="Smok wielki">
                <img src="smok3.jpg" alt="Skrzydlaty łaciaty">

            </section>
        </main>
        <footer>
               <p>Strone wyknował: Wojciech Pawluk<p> 
        </footer>
                <script src="main.js"></script>
        </section>
</body>
</html>