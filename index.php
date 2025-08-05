<?php 
$cssPath = "/assets/style.css";
include("includes/header.php"); 

$students = json_decode(file_get_contents(__DIR__ . '/data/students.json'), true);
if (!is_array($students)) $students = [];
$totalStudents = count($students);
?>

    <h2 style="text-align:center;">Welcome to Student Manager using Arrays!
    </h2>



<h2 style="text-align:center;">📊 Student Dashboard</h2>

<div class="dashboard">

  <div class="card">
     <h3>Total Students</h3>
       <p style="font-size:32px; font-weight:bold;">
        <?php echo $totalStudents; 
          ?>
       </p>
  </div>

  <a href="/php/student_manager/views/add.php" style="text-decoration:none; color:black;">
    <div class="card">
      <h3>➕ Add Student</h3>
      <p>Go to Form</p>
    </div>
  </a>

  <a href="/php/student_manager/views/list.php" style="text-decoration:none; color:black;">
    <div class="card">
      <h3>📋 View List</h3>
      <p>See All Students</p>
    </div>
  </a>
</div>

