<?php
// db.php
$host = "localhost";
$user = "BIBLIA_USER";   // schimbă cu userul MySQL
$pass = "PAROLA_TARE";   // schimbă cu parola ta
$db   = "BIBLIA_DB";     // schimbă cu numele bazei tale

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    http_response_code(500);
    die("Eroare conectare DB: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8");
?>
