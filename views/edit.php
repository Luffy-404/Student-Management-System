<?php
$dataFile = "../data/students.json";
$students = json_decode(file_get_contents($dataFile), true);
$index = $_GET['index'] ?? -1;

if ($index < 0 || !isset($students[$index])) {
    die("Invalid student index.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $students[$index]['roll'] = $_POST["roll"];
    $students[$index]['name'] = $_POST["name"];
    $students[$index]['marks'] = $_POST["marks"];

    file_put_contents($dataFile, json_encode($students, JSON_PRETTY_PRINT));
   header("Location: ../views/list.php");
    exit;
}

$student = $students[$index];
?>

<?php 
$cssPath = "../assets/style.css";
include("../includes/header.php"); 
?>

<<div class="student-edit">
  <h2 style="text-align:center;">✏️ Edit Student</h2>

  <form method="POST" action="">
    <label for="roll">Roll No:</label>
    <input type="number" id="roll" name="roll" value="<?php echo $student['roll']; ?>" required readonly>

    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?php echo $student['name']; ?>" required>

    <label for="marks">Marks:</label>
    <input type="number" id="marks" name="marks" value="<?php echo $student['marks']; ?>" required>

    <button type="submit">Update Student</button>
  </form>
</div>

