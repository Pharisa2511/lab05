<?php
require("connect_db.php");

// 1. รับค่าพื้นฐานจากฟอร์ม
$course_code = mysqli_real_escape_string($conn, $_POST['course_code']);
$course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
$credit      = mysqli_real_escape_string($conn, $_POST['credit']);

// 2. (นี่คือตรรกะที่เหมือน save_student.php)
//    เช็กว่ามี 'course_code_edit' (ที่ซ่อนไว้) ส่งมาหรือไม่?
if (isset($_POST["course_code_edit"])) {
    
    // 3. ถ้ามี = นี่คือการ Edit (มาจาก edit_course.php)
    $course_code_edit = mysqli_real_escape_string($conn, $_POST['course_code_edit']);
    
    // เราจะใช้คำสั่ง "UPDATE" (ตาราง 'courses' มี s)
    $sql = "UPDATE courses SET 
                course_code='$course_code', 
                course_name='$course_name', 
                credit='$credit' 
            WHERE course_code='$course_code_edit'";
            
} else {
    
    // 4. ถ้าไม่มี = นี่คือการ Add (มาจาก add_course.php)
    
    // เราจะใช้คำสั่ง "INSERT" (ตาราง 'courses' มี s)
    $sql = "INSERT INTO courses (course_code, course_name, credit) 
            VALUES ('$course_code', '$course_name', '$credit')";
}

// 5. รันคำสั่ง SQL (ไม่ว่าจะเป็น INSERT หรือ UPDATE)
if (mysqli_query($conn, $sql)) {
    // สำเร็จ (ไม่ต้อง echo อะไร เพราะจะ header อยู่แล้ว)
} else {
    // ถ้า Error (เช่น Duplicate ตอน Add หรือปัญหาอื่นๆ)
    echo "Error: " . mysqli_error($conn);
}

// 6. กลับไปหน้า List
header("location: course_list.php");
exit(0);
?>