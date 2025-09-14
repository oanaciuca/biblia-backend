<?php
// import_ont.php
ini_set('memory_limit','512M');
set_time_limit(0);

require "db.php";

$filename = "RCCV.ont"; // fișierul cu textul Bibliei
$fh = fopen($filename, "r");
if (!$fh) die("Nu pot deschide fisierul $filename");

$stmt = $mysqli->prepare("INSERT INTO verses (book_code, chapter, verse, text_ro) VALUES (?, ?, ?, ?)");
if (!$stmt) die("Eroare prepare: ".$mysqli->error);

$lineNo = 0;
while (($line = fgets($fh)) !== false) {
    $lineNo++;
    $line = trim($line);
    if ($line === "") continue;

    $book = substr($line, 0, 2); 
    $chapter = intval(substr($line, 2, 3));
    $verse = intval(substr($line, 5, 3));
    $text = substr($line, 8);

    $stmt->bind_param("siis", $book, $chapter, $verse, $text);
    if (!$stmt->execute()) {
        echo "Eroare la linia $lineNo: ".$stmt->error."<br>";
    }
}
$stmt->close();
fclose($fh);
$mysqli->close();

echo "✅ Import terminat!";
?>
