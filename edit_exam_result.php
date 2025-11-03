<?php
require("connect_db.php");

// 1. รับ id ที่ส่งมาจาก URL
if (!isset($_GET['id'])) {
    die("No ID provided.");
}
$id_to_edit = mysqli_real_escape_string($conn, $_GET['id']);

// 2. ดึงข้อมูลเดิมมาแสดง
$sql = "SELECT * FROM exam_results WHERE id = $id_to_edit";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Record not found.");
}
?>

<html>
<head><title>Edit Exam Result</title></head>
<body>
    <center>
        <h2>Edit Exam Result (ID: <?php echo $row['id']; ?>)</h2>
        
        <form action="save_exam_result.php" method="POST">
            
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            
            <table border="1" cellpadding="5">
                <tr>
                    <td>Course Code:</td>
                    <td><input type="text" name="course_code" value="<?php echo $row['course_code']; ?>"></td>
                </tr>
                <tr>
                    <td>Student Code:</td>
                    <td><input type="text" name="student_code" value="<?php echo $row['student_code']; ?>"></td>
                </tr>
                <tr>
                    <td>Point:</td>
                    <td><input type="text" name="point" value="<?php echo $row['point']; ?>"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="Save Changes">
                    </td>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>