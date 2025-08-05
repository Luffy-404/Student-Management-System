<?php
$cssPath = "../assets/style.css";
include("../includes/header.php");


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newStudent = [
        "roll" => $_POST["roll"],
        "name" => $_POST["name"],
        "marks" => $_POST["marks"]
    ];

  $dataFile = __DIR__ . "/../data/students.json";

    // 1️⃣ Read existing students
    $students = [];

    if (file_exists($dataFile)) {
        $json = file_get_contents($dataFile);
        $students = json_decode($json, true);
        if (!is_array($students)) {
            $students = []; // fallback if file empty or corrupt
        }
    }

    // 2️⃣ Add new student
    $students[] = $newStudent;

    // 3️⃣ Save updated list back to file
    $jsonData = json_encode($students, JSON_PRETTY_PRINT);
    if (file_put_contents($dataFile, $jsonData)) {
        // 4️⃣ Redirect to list
        header("Location: ../views/list.php"); 
        exit;
    } else {
        echo "❌ Failed to write to JSON file";
    }
}
?>

<div class="add-form-container">
<h2 style="text-align:center;">Student Form</h2>

  
<form method="POST" action="add.php"> 
       <label for = "Roll"> Roll No:</label>
       <input type ="number" id="roll" name="roll" required>

        <label for ="name"> Name:</label>
        <input type ="text" id="name" name="name" required>

         <label for ="marks">Marks:</label>
         <input type ="number" id="marks" name="marks" required>
  
        <button type= "Submit"> Add Student </button>
</form>
</div>