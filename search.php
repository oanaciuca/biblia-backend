<?php
// search.php
header('Content-Type: application/json; charset=utf-8');
require "db.php";

$q = trim($_GET['q'] ?? '');
if ($q === '') { echo json_encode([]); exit; }

$escaped = $mysqli->real_escape_string($q);
$sql = "SELECT book_code, chapter, verse, text_ro
        FROM verses 
        WHERE text_ro LIKE '%$escaped%'
        LIMIT 200";

$res = $mysqli->query($sql);
$rows = [];
if ($res) { while ($r = $res->fetch_assoc()) $rows[] = $r; }

echo json_encode($rows, JSON_UNESCAPED_UNICODE);
$mysqli->close();
?>
