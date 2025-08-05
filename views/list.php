<?php
$cssPath = "../assets/style.css";
include("../includes/header.php");
$dataFile = "../data/students.json";
$students = json_decode(file_get_contents($dataFile), true);
?>

<div class="student-list">
  <h2>📋 Student List</h2>

  <table class="student-table">
    <thead>
      <tr>
        <th>Roll No</th>
        <th>Name</th>
        <th>Marks</th>
      </tr>
    </thead>
    <tbody>
  <?php foreach ($students as $index => $student): ?>
  <tr>
    <td><?php echo $student['roll']; ?></td>
    <td><?php echo $student['name']; ?></td>
    <td><?php echo $student['marks']; ?></td>
    <td>
      <a href="edit.php?index=<?php echo $index; ?>">✏️ Edit</a> |
      <a href="delete.php?index=<?php echo $index; ?>" onclick="return confirm('Are you sure?')">❌ Delete</a>
    </td>
  </tr>
<?php endforeach; ?>
    </tbody>
  </table>
</div>
