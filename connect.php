<?php
$host = "localhost";
$username = "cuerquis_user";
$password = "Cuerquis129!";
$database = "cuerquis_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Error in connection" . mysqli_connect_error());
}
else{
    // echo "Connection successfull";
}

?>