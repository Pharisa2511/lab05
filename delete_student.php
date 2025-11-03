<?php
require("connect_db.php");
$student_code = $_GET["student_code"];

$sql = "DELETE FROM students WHERE student_code='$student_code'";

if (mysqli_query($conn, $sql)) {
    echo "Student deleted successfully";
} else {
    echo "Error deleting student: " . mysqli_error($conn);
}

header("location: student_list.php");
exit(0);
?>
