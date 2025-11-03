<?php
require("connect_db.php");

// 1. ตรวจสอบว่าข้อมูลถูกส่งมาแบบ POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. รับข้อมูลจากฟอร์ม (และป้องกัน SQL Injection)
    $course_code  = mysqli_real_escape_string($conn, $_POST['course_code']);
    $student_code = mysqli_real_escape_string($conn, $_POST['student_code']);
    $point        = mysqli_real_escape_string($conn, $_POST['point']);

    // 3. สร้างคำสั่ง SQL INSERT
    $sql = "INSERT INTO exam_results (course_code, student_code, point) 
            VALUES ('$course_code', '$student_code', '$point')";

    if (mysqli_query($conn, $sql)) {
        // 4. ถ้าบันทึกสำเร็จ ให้เด้งกลับไปหน้า list
        echo "New record created successfully";
        header("Location: exam_result_list.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} else {
    echo "Invalid request method.";
}

mysqli_close($conn);
?>