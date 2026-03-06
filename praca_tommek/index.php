<?php
    $imie = $_POST["imie"] ?? null;
    $nazwisko = $_POST["nazwisko"] ?? null;
    $wiek = $_POST["wiek"] ?? null;
    $plec = $_POST["plec"] ?? null;
    $zgoda = $_POST["zgoda"] ?? 0;
    $cos = $_POST["cos"] ?? null;
    var_dump($_POST);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php


    $conn = mysqli_connect("localhost","root","","fiut");
    $query = "INSERT INTO `fiut1` (`imie`, `nazwisko`,`wiek`,`plec`,`zgoda`)
    VALUES ('$imie','$nazwisko','$wiek','$plec','$zgoda');";
    // if($imie !== null && $nazwisko !== null && $wiek !== null && $plec !== null) {
    if ($imie != $_POST['imie']) {
    mysqli_query($conn, $query);
    }
    mysqli_close($conn);
    ?>
    <div class="main">
        <div class="lewy">
            <form action="index.php" class="formularz" method="post">
                <div class="dane">
                    <h3>Imie</h3> <br>
                    <input type="text" class="tekst" placeholder="Imie" name="imie" id="imie"> <br>
                    </input>
                    <h3>Nazwisko</h3> <br>
                    <input type="text" class="tekst" placeholder="Nazwisko" name="nazwisko" id="nazwisko"> <br>
                    </input>
                    <h3>Wiek</h3> <br>
                    <input type="number" class="tekst" placeholder="Wiek" name="wiek" min="18" max="120" id="wiek"> <br>
                    </input>
                </div>
                <div class="gender">
                    <div class="gender1">
                        <label for="G0">

                            <h3>K*bieta</h3>
                        </label>
                        <input type="radio" name="plec" id="G0" value="k*bieta"> <br>

                    </div>
                    
                        <div class="gender1">
                            <label for="G1">
                            <h3>Mężczyzna</h3>
                            </label>
                            <input type="radio" name="plec" id="G1" value="Mężczyzna"> <br>
                </div> 
        </div>
        <div class="potwierdzenie">
            <label for="zyd">
                <input id="zyd" type="checkbox" name="zgoda" value="1"> Przesłane dane są zgodne z prawdą
            </label>
        </div>
        <div class="submit">
            <input type="submit" class="button" name="cos" value="Prześlij Dalej">
        </div>
        </form>
    </div>
    <div class="prawy">
        <table>
         <?php
    $conn = mysqli_connect("localhost", "root" , "", "fiut");
    $query = "SELECT * FROM fiut1";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_row($result)) {


 echo "
    <tr>
        <td>$row[0]</td>
        <td>$row[1]</td>
        <td>$row[2]</td>
        <td>$row[3]</td>
        <td>$row[4]</td>
        <td>$row[5]</td>
    </tr>
        ";
    }
    mysqli_close($conn);    
    ?>
    </table>
    </div>
    </div>
</body>
</html>