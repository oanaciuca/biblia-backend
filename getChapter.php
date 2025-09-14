<?php
// getChapter.php
header('Content-Type: application/json; charset=utf-8');
require "db.php";

$book = $_GET['book'] ?? '';
$chapter = intval($_GET['chapter'] ?? 0);

$stmt = $mysqli->prepare("SELECT verse, text_ro FROM verses WHERE book_code = ? AND chapter = ? ORDER BY verse");
$stmt->bind_param("si", $book, $chapter);
$stmt->execute();
$res = $stmt->get_result();

$rows = $res->fetch_all(MYSQLI_ASSOC);
echo json_encode($rows, JSON_UNESCAPED_UNICODE);

$stmt->close();
$mysqli->close();
?>
