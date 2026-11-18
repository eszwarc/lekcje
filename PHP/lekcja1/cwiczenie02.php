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
            grid-template-columns: 50% 50%;
            width: 100%;
        }
    </style>
</head>
<body>
    <h1>Pętle</h1>
    <div id="div1">
        <div>
            <h2>1a</h2>
            <form action="" method="post">
                ile cyfr wypisac:
                <input type="text" name="1a">
                <button type="submit">OK</button>
            </form>
            <?php 
            if (isset($_POST['1a'])){
                for ($i =1; $i<=$_POST['1a']; $i++){
                     echo $i. ' ';
                }
            }
             ?>
        </div>
        <div>
            <h2>1b</h2>
            <form action="" method="post">
                ile cyfr wypisac:
                <input type="text" name="1b">
                <button type="submit">OK</button>
            </form>
            <?php 
            if (isset($_POST['1b'])){
                for ($i =1; $i<=$_POST['1b']; $i++){
                     echo $i. "<br>";
                }
            }
             ?>
        </div>
        <div>
            <h2>1c</h2>
            <form action="" method="post">
                ile cyfr wypisac:
                <input type="text" name="1c">
                <button type="submit">OK</button>
            </form>
            <?php 
            if (isset($_POST['1c'])){
                for ($i = $_POST['1c']; $i>=1; $i--){
                     echo $i. ' ';
                }
            }
             ?>
        </div>
        <div>
            <h2>1d</h2>
            <form action="" method="post">
                start:
                <input type="text" name="1d_start" size="3">
                krok:
                <input type="text" name="1d_krok" size="3">
                koniec:
                <input type="text" name="1d_koniec" size="3">
                <button type="submit">OK</button>
            </form>
            <?php 
            if (isset($_POST['1d_start']) && ($_POST['1d_krok']) && ($_POST['1d_koniec'])){
                for($i = $_POST['1d_start']; $i <= $_POST['1d_koniec']; $i += $_POST['1d_krok']){
                    echo $i. ' ';
                }
            }
             ?>
        </div>
        <div>
            <h2>2</h2>
            <form action="" method="post">
                ile masz lat:
                <select name="wiek" >
                    <?php
                    for($i = 1; $i <= 133; $i ++){
                        echo '<option>'. $i .'</option>';
                    } 
                     ?>
                </select>
                <button type="submit">OK</button>
            </form><br>
            <?php 
            echo $_POST['wiek'].'!'.' Jestes w kwiecie wieku!!!';
            ?>
        </div>
        <div>
             <h2>3</h2>
            <form action="" method="get">
                Ile cyfr: <input type="text" name="3_ile"><br>
                pion/poziom <select name="3_dir">
                    <option>Poziom</option>
                    <option>Pion</option>
                </select><br>
                krok: <input type="text" name="3_step">
                <input type="submit" value="OK">
            </form> <br>
            <?php 
            
            ?>
        </div>
    </div>
</body>
</html>