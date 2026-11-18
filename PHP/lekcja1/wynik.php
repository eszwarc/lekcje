<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $wiek = $_POST['wiek'];
    if ($wiek <18){
        echo "Jestes nastolatkiem";
    } else if ($wiek >18 && $wiek <30) {
        echo "Trzydziestka na karku";
    } else {
        echo "Starosc nie radosc";
    }
    ?>
</body>
</html>