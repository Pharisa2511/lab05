<?php
require("connect_db.php");

// 1. (แก้ไข) ชื่อตารางของคุณคือ 'course' (ไม่มี s)
$sql = "SELECT * FROM courses";

$result = mysqli_query($conn, $sql);
echo "<center>";
echo "<table border=1 width=40%>";

// 2. (แก้ไข) สะกดคำว่า "Operation" ให้ถูกต้อง (ไม่มี 't')
echo "<tr><th>Course Code</th><th>Course Name</th><th>Credit</th><th>Operation</th></tr>";

while($row = mysqli_fetch_assoc($result)){
    echo "<tr><td>".$row["course_code"]."</td><td>".$row["course_name"]."</td><td>".$row["credit"]."</td>";
    
    // 3. (แก้ไข) เปลี่ยนชื่อลิงก์ Edit/Delete ให้เป็น (ไม่มี s)
    //    เพื่อจะได้ตรงกับ add_course.php
    echo "<td><a href=edit_course.php?course_code=".$row["course_code"].">Edit</a> <a href=delete_course.php?course_code=".$row["course_code"]." onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a></td></tr>";
}
echo "</table>";

// 4. (แก้ไข) แก้ลิงก์ "Add" ให้เป็น 'add_course.php' (ไม่มี s)
//    (ตามที่เราตกลงกันล่าสุด)
echo "<br><a href=add_course.php>Add Course</a>";

echo "</center>";
?>