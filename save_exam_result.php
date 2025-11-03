<?php
require("connect_db.php");

// 1. รับข้อมูลจากฟอร์ม
$course_code  = mysqli_real_escape_string($conn, $_POST['course_code']);
$student_code = mysqli_real_escape_string($conn, $_POST['student_code']);
$point        = mysqli_real_escape_string($conn, $_POST['point']);

// 2. (ตรรกะอัจฉริยะ) เช็กว่ามี 'id' ถูกส่งมาด้วยหรือไม่?
//    (ถ้ามี id ส่งมา = มาจากหน้า Edit)
if (isset($_POST["id"]) && !empty($_POST["id"])) {
    
    // 3. ถ้ามี = นี่คือการ Edit (มาจาก edit_exam_result.php)
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    
    // เราจะใช้คำสั่ง "UPDATE"
    $sql = "UPDATE exam_results SET 
                course_code = '$course_code', 
                student_code = '$student_code', 
                point = '$point' 
            WHERE 
                id = $id";
            
} else {
    
    // 4. ถ้าไม่มี = นี่คือการ Add (มาจาก add_exam_result.php)
    
    // เราจะใช้คำสั่ง "INSERT"
    $sql = "INSERT INTO exam_results (course_code, student_code, point) 
            VALUES ('$course_code', '$student_code', '$point')";
}

// 5. รันคำสั่ง SQL (ไม่ว่าจะเป็น INSERT หรือ UPDATE)
if (mysqli_query($conn, $sql)) {
    // สำเร็จ
} else {
    // ถ้า Error (เช่น Duplicate ตอน Add หรือปัญหาอื่นๆ)
    echo "Error: " . mysqli_error($conn);
}

// 6. กลับไปหน้า List
header("location: exam_result_list.php");
exit(0);
?>