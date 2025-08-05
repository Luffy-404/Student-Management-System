<?php
$dataFile = "../data/students.json";
$students = json_decode(file_get_contents($dataFile), true);
$index = $_GET['index'] ?? -1;

if ($index >= 0 && isset($students[$index])) {
    array_splice($students, $index, 1); // Remove 1 element at index
    file_put_contents($dataFile, json_encode($students, JSON_PRETTY_PRINT));
}

header("Location: ../views/list.php");
exit;
?>
