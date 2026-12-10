<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <?php 
         include("connection.php");

          if(isset($_GET['nominal']) && isset($_GET['nr_kat']) && isset($_GET['stop']) && isset($_GET['rok']) && isset($_GET['kraj']))  {


            $kraj = $_GET['kraj']
            $nominal = $_GET['nominal']
            $nr_kat = $_GET['nr_kat']
            $stop = $_GET['stop']
            $rok = $_GET['rok']
            
          }

        
    ?> 


    <!-- <table>
        <tr>
            <th></th>
            <th>nominał</th>
            <th>nr.kat</th>
            <th>stop</th>
            <th>rok</th>
            <th></th>
        </tr>
    
    <?php 
    

     ?>
    </table> -->
    <form action="baza.php" method="get">
    <tr>
        <td>
            <select name="kraj">
                <?php 
                    $sql_kraje = "SELECT * FROM kraje";
                    $kraje = $mysqli->query($sql_kraje);
                    while($row =mysqli_fetch_assoc($kraje)){
                        echo ("<option>" . $row['nazwa'] . "</option>");
                    }
                 ?>
            </select>
        </td>
        <td><input type="text" name="nominal" placeholder="Nominał"></td>
        <td><input type="text" name="nr_kat" placeholder="Nr kat."></td>
        <td>
            <select name = 'stop'>
                <?php 
                    $sql_stopy = "SELECT * FROM stopy";
                    $stopy = $mysqli->query($sql_stopy);
                    while($row =mysqli_fetch_assoc($stopy)){
                        echo ("<option>" . $row['nazwa'] . "</option>");
                    }
                ?>
            </select>
        </td>
        <td><input type="text" name="rok" placeholder="Rok"></td>
        <td><button type="submit">OK</button></td>
    </tr>
</form>
<?php
    if (isset($_GET['nominal'])) {
        echo "Wpisałeś nominał: " . $_GET['nominal'];
    }
?>
</body>
</html>