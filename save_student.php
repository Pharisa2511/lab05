<?php
require("connect_db.php");
$student_code = $_POST["student_code"];
$student_name = $_POST["student_name"];
$gender = $_POST["gender"];

// Check if this is an edit operation (student_code_edit exists)
if (isset($_POST["student_code_edit"])) {
    $student_code_edit = $_POST["student_code_edit"];
    $sql = "UPDATE students SET student_code='$student_code', student_name='$student_name', gender='$gender' WHERE student_code='$student_code_edit'";
} else {
    // This is a new student addition
    $sql = "INSERT INTO students (student_code, student_name, gender) VALUES ('$student_code', '$student_name', '$gender')";
}

if (mysqli_query($conn, $sql)) {
    if (isset($_POST["student_code_edit"])) {
        echo "Student updated successfully";
    } else {
        echo "Student added successfully";
    }
} else {
    echo "Error: " . mysqli_error($conn);
}

header("location: student_list.php");
exit(0);
?>