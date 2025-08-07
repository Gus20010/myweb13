<?php
    $servername = "localhost";
    $username =  "root";
    $password = "";
    $dbname = "mydb13";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Connection filed: " . mysqli_connect_error());
    }
      //  echo "Connection succesfully: ";
?>