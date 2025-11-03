<?php
require("connect_db.php");

// 1. (สำคัญ) รับค่าและป้องกัน SQL Injection
if (!isset($_GET['course_code']) || empty($_GET['course_code'])) {
    die("Please select a course.");
}
$course_code = mysqli_real_escape_string($conn, $_GET["course_code"]);

// 2. ดึงชื่อวิชามาแสดงเป็นหัวข้อ
$sql = "SELECT * FROM course WHERE course_code='$course_code'";
$result = mysqli_query($conn, $sql);
$course = mysqli_fetch_assoc($result);

// 3. ดึงผลสอบ โดย JOIN ตาราง students เพื่อเอาชื่อนักเรียน
$sql = "SELECT E.student_code, S.student_name, E.point"; // เลือก E.* จะได้ id, course_code มาด้วย
$sql .= " FROM exam_results AS E";
$sql .= " INNER JOIN students AS S ON E.student_code=S.student_code";
$sql .= " WHERE E.course_code='$course_code'";
$sql .= " ORDER BY E.student_code ASC";

$result = mysqli_query($conn, $sql);

echo "<center>";
// 4. แสดงชื่อวิชาที่หัวตาราง
echo "<h1>Exam Result: " . $course["course_name"] . "</h1>";
echo "<table border=1 width=40%>";
echo "<tr><th>Student Code</th><th>Student Name</th><th>Point</th></tr>";

// 5. วนลูปแสดงผล (ใช้ point และ student_name ที่ถูกต้อง)
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>" . $row["student_code"] . "</td><td>" . $row["student_name"]
            . "</td><td>" . $row["point"] . "</td></tr>";
    }
} else {
    echo "<tr><td colspan='3'>No results found for this course.</td></tr>";
}

echo "</table>";
echo "<br><a href='exam_result.php'>Go Back</a>"; // เพิ่มลิงก์กลับ
echo "</center>";

mysqli_close($conn);
?>