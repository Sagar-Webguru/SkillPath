<?php
$host = "localhost"; // usually localhost
$user = "root";      // your MySQL username
$pass = "";          // your MySQL password
$dbname = "skillpathweb"; // database name

$conn = mysqli_connect($host, $user, $pass, $dbname);



if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
<?php
$host = "localhost"; // usually localhost
$user = "root";      // your MySQL username
$pass = "";          // your MySQL password
$dbname = "skillpathweb"; // database name

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
