<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $mysqli = mysqli_connect("localhost","root","root","schronisko");

    $sql = "SELECT z.id, z.imie, z.id_gatunku, z.wiek, z.data_przyjecia, z.opis , z.status, g.nazwa FROM zwierzeta z INNER JOIN gatunki g  ON z.id_gatunku = g.id ORDER BY z.id;";
   

    echo  "<form method='get' action=''> <input type= 'input' name='filtr'> <button type='submit'>zatwierdz </button> </form>";
    if (isset($_GET['filtr'])) {
        $szukaj =$_GET['filtr'];
        $sql = "SELECT z.id, z.imie, z.id_gatunku, z.wiek, z.data_przyjecia, z.opis , z.status, g.nazwa FROM zwierzeta z INNER JOIN gatunki g   ON z.id_gatunku = g.id WHERE z.opis LIKE '%$szukaj%' OR z.imie LIKE '%$szukaj%' ORDER BY z.id;";
    }


    if (isset($_POST['newGatunek'])){
        $newGatunek = $_POST['newGatunek'];
        $sql_insert = "INSERT INTO gatunki (nazwa) VALUES ('$newGatunek')";
       
        $mysqli->query($sql_insert);
         echo ("Dodano nowy gatunek!: " . $newGatunek);
    }


    $result = $mysqli->query($sql);

    

    

    echo "<table border=1>";
    echo "<tr> <th>Imie</th><th>Gatunek</th><th>Wiek</th><th>Data przyjecia</th><th>Opis</th><th>Status</th> <th></th></tr>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo ("<td>" . $row['imie'] . "</td>");
        echo ("<td>" . $row['nazwa'] . "</td>");
        echo ("<td>" . $row['wiek'] . "</td>");
        echo ("<td>" . $row['data_przyjecia'] . "</td>");
        echo ("<td>" . $row['opis'] . "</td>");
        echo ("<td>" . $row['status'] . "</td>");
        echo "<td>";
            if ($row['status'] == 'nowe') {
                 echo "<form method='post' action=''>
                    <input type='hidden' name='id' value='" . $row['id'] . "'>
                    <button type='submit' name='zarezerwuj'>Zarezerwuj</button>
                    </form>";
            }
            if ($row['status'] == 'zarezerwowane') {
                    echo "<form method='post' action=''>
                    <input type='hidden' name='id' value='" . $row['id'] . "'>
                    <button type='submit' name='adoptuj'>Adoptuj</button>
                    </form>";
    }
        echo "</td>";
        echo "</tr>";
    };

    echo "<form method='post' action=''>Nazwa gatunku <input type='text' name='newGatunek'><button type='submit'>zatwierdz</button></form>";




    ?>
    
</body>
</html>