<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h1{
            text-align: center;
        }
        #div1{
            display: grid;
            grid-template-columns: auto auto;
         }
    </style>
</head>

<body>
    <h1>Pobieranie wartosci z formularza, instrukcja warunkowa</h1>
    <div id="div1">
        <div>
            <h2>1</h2>
            <form action="cwiczenie01.php" method="post">
            <input type="text" name="1">
            <button type="submit">OK</button>
            </form><br>
            Wpisano: <?php if (isset($_POST['1'])) echo $_POST['1']. "<br>" ?>
        </div>
        <div>
            <h2>2</h2>
            <form action="wynik.php" method="post">
                ile masz lat? <br>
                <input type="text" name="wiek">
                <button type="submit">OK</button>
            </form><br>
        </div>
        <div>
            <h2>3</h2>
            <form action="cwiczenie01.php" method="get">
                czy lubisz zime? <br>
                <select name="3">
                    <option value="TAK">TAK</option>
                    <option value="NIE">NIE</option>
                </select>
                <button type="submit">OK</button>
            </form>
            <?php 
            if (isset($_GET['3'])) {
                if ($_GET['3'] == "TAK"){
                echo "ja tez";
                } else if ($_GET['3'] == "NIE"){
                echo "szkoda";
                }
            }
            ?>
        </div>
        <div>
            <h2>4a</h2>
            <form action="cwiczenie01.php" method="post">
                <input type="text" name="4a1">
                <select name="4a_op">
                    <option value="<"><</option>
                    <option value="<="><=</option>
                    <option value="=">=</option>
                    <option value=">">></option>
                    <option value=">=">>=</option>
                </select>
                <input type="text" name="4a2">?
                <button type="submit">OK</button>
            </form> <br>
            <?php 
            if (isset($_POST['4a1']) && isset($_POST['4a2'])) {
                $liczba1 = $_POST['4a1'];
                $liczba2 = $_POST['4a2'];
                switch ($_POST['4a_op']){
                    case "<":
                        $result = $liczba1 < $liczba2;
                        break;
                    case "<=":
                        $result = $liczba1 <= $liczba2;
                        break;
                    case "=":
                        $result = $liczba1 = $liczba2;
                        break;
                    case ">":
                        $result = $liczba1 > $liczba2;
                        break;    
                    case ">=":
                        $result = $liczba1 >= $liczba2;
                        break;
                    default:
                        $result = false;
                }
                if ($result == true) {
                    echo "TAK";
                } else {
                    echo "NIE";
                }
            
            }
            else {
                echo "";
            }
            ?>
        </div>
        <div>
            <h2>4b</h2>
            <form action="cwiczenie01.php" method="post">
                 <input type="text" name="4b1">
                <select name="4b_op">
                    <option value="<"><</option>
                    <option value="<="><=</option>
                    <option value="=">=</option>
                    <option value=">">></option>
                    <option value=">=">>=</option>
                </select>
                <input type="text" name="4b2">?
                <input type="image" src="https://img.magnific.com/premium-wektory/znak-ok-z-ikona-symbolu-reki_423491-228.jpg?semt=ais_hy" style="width: 25px;position: relative; top: 10px;">
            </form><br>
            <?php 
            if (isset($_POST['4b1']) && isset($_POST['4b2'])) {
                $liczba1 = $_POST['4b1'];
                $liczba2 = $_POST['4b2'];
                switch ($_POST['4b_op']){
                    case "<":
                        $result = $liczba1 < $liczba2;
                        break;
                    case "<=":
                        $result = $liczba1 <= $liczba2;
                        break;
                    case "=":
                        $result = $liczba1 = $liczba2;
                        break;
                    case ">":
                        $result = $liczba1 > $liczba2;
                        break;    
                    case ">=":
                        $result = $liczba1 >= $liczba2;
                        break;
                    default:
                        $result = false;
                }
                if ($result == true) {
                    echo "TAK";
                } else {
                    echo "NIE";
                }
            
            }
            else {
                echo "";
            }
            ?>
        </div>
        <div>
            <h2>5a</h2>
            <form action="" method="post">
                Wpisz wspolczynniki rownania kwadratowego: <br>
                <input type="text" name="5a_1" size="1">x<sup>2</sup> +
                <input type="text" size="1" name="5a_2">x+
                <input type="text" name="5a_3" size="1">=0
                <button type="submit">oblicz pierwiastki</button>
            </form><br>
            <?php 
            if (isset($_POST['5a_1']) && isset($_POST['5a_2']) && isset($_POST['5a_3'])){
                   $a = $_POST['5a_1'];
                   $b = $_POST['5a_2']; 
                   $c = $_POST['5a_3'];
                   $delta = $b**2 - (4* $a * $c);
                   if ($delta <0){
                        echo 'delta = '. $delta. '<br>';
                        echo 'brak pierwiastkow';
                   } else if ($delta == 0) {
                        echo 'delta = '. $delta. '<br>';
                        echo "x<sub>0</sub> = ".(-$b/2*$a);
                   } else {
                        echo 'delta = '. $delta. '<br>';
                        echo "x<sub>1</sub> = ". (-$b-sqrt($delta))/(2*$a);
                        echo "<br>";
                        echo "x<sub>2</sub> = ". (-$b+sqrt($delta))/(2*$a);
                   }
            }
            ?>
        </div>
        <div>
            <h2>5b</h2>
            <form action="" method="post">
                Wpisz wspolczynniki rownania kwadratowego: <br>
                <input type="text" name="5b_1" size="1">x<sup>2</sup> +
                <input type="text" size="1" name="5b_2">x+
                <input type="text" name="5b_3" size="1">=0
                <button type="submit">oblicz pierwiastki</button>
            </form>
            <?php 
                 if (isset($_POST['5b_1']) && isset($_POST['5b_2']) && isset($_POST['5b_3'])){
                   $a = $_POST['5b_1'];
                   $b = $_POST['5b_2']; 
                   $c = $_POST['5b_3'];
                   $delta = $b**2 - (4* $a * $c);
                   echo "&#916 = "."<input style='color:red;' size='2' disabled value=".$delta."> ";
                   if ($delta <0){
                        echo 'BRAK ROZWIĄZAŃ';
                   } else if ($delta == 0) {
                        echo " x<sub>0</sub>= "."<input style='color:green;' disabled value=".(-$b*2*$a).">";
                   } else {
                        echo " x<sub>1</sub>= "."<input style='color:green;' disabled value=".(-$b-sqrt($delta))/(2*$a).">";
                        echo " x<sub>2</sub>= "."<input style='color:green;' disabled value=".(-$b+sqrt($delta))/(2*$a).">";
                   }
            }
            ?>
        </div>
</div>  
</body>
</html>