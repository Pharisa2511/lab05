<?php
require("connect_db.php");

// 1. รับ course_code ที่ส่งมาจาก URL
if (!isset($_GET['course_code'])) {
    die("Error: Missing course_code.");
}
$course_code_get = mysqli_real_escape_string($conn, $_GET['course_code']);

// 2. ดึงข้อมูลเดิมของวิชานี้ (ใช้ตาราง 'courses' มี s)
$sql = "SELECT * FROM courses WHERE course_code = '$course_code_get'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Error: Course not found.");
}
?>

<html>
<head><title>Edit Course</title></head>
<body>
<center>
    <h2>Edit Course: <?php echo $row['course_name']; ?></h2>
    
    <form action="save_course.php" method="POST">
    
        <input type="hidden" name="course_code_edit" value="<?php echo $row['course_code']; ?>">
        
        <table border="1" width="40%">
            <tr>
                <td>Course Code:</td>
                <td><input type="text" name="course_code" value="<?php echo $row['course_code']; ?>"></td>
            </tr>
            <tr>
                <td>Course Name:</td>
                <td><input type="text" name="course_name" value="<?php echo $row['course_name']; ?>"></td>
            </tr>
            <tr>
                <td>Credit:</td>
                <td><input type="text" name="credit" value="<?php echo $row['credit']; ?>"></td>
            </tr>
            <tr>
                <td colspan="2"><center><input type="submit" value="Save Changes"></center></td>
            </tr>
        </table>
    </form>
</center>
</body>
</html>