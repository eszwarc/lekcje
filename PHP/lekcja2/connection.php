 <?php
    $user = 'root';
    $password = 'root';
    $host = "localhost";
    $dbname = "flagi";
    $mysqli = mysqli_connect($host, $user, $password, $dbname);


    if ($mysqli -> connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
        exit();
    }

?>