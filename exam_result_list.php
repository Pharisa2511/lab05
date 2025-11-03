<?php
require("connect_db.php");
// 1. ดึงข้อมูลจากตาราง exam_results ตรงๆ
$sql = "SELECT id, course_code, student_code, point FROM exam_results ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

echo "<center>";
echo "<h2>Exam Result List</h2>";
echo "<table border=1 width=50%>"; // ขยายตารางเล็กน้อย
    
// 2. เพิ่มหัวตาราง "Operation"
echo "<tr>
        <th>ID</th>
        <th>Course Code</th>
        <th>Student Code</th>
        <th>Point</th>
        <th>Operation</th>
      </tr>";

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        
        // 3. แสดงข้อมูลดิบ (รหัส)
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["course_code"] . "</td>";
        echo "<td>" . $row["student_code"] . "</td>";
        echo "<td>" . $row["point"] . "</td>";
        
        // 4. (นี่คือส่วนที่คุณต้องการ) เพิ่มลิงก์ Edit และ Delete
        //    (โดยอ้างอิงจาก 'id' ของผลสอบ)
        echo "<td><a href=edit_exam_result.php?id=".$row["id"].">Edit</a> <a href=delete_exam_result.php?id=".$row["id"]." onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a></td></tr>";
    }
} else {
    echo "<tr><td colspan='5'>0 results</td></tr>";
}
echo "</table>";
echo "<br><a href=exam_result.php>Add New Exam Result</a>";
echo "</center>";
mysqli_close($conn);
?>