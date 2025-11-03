<html>
<head>
    <title>Add New Exam Result</title>
</head>
<body>
    <center>
        <h2>Add New Exam Result</h2>
        
        <form action="save_exam_result.php" method="POST">
            
            <table border="1" cellpadding="5">
                <tr>
                    <td>Course Code:</td>
                    <td><input type="text" name="course_code" placeholder="e.g., CS101" required></td>
                </tr>
                <tr>
                    <td>Student Code:</td>
                    <td><input type="text" name="student_code" placeholder="e.g., 65001" required></td>
                </tr>
                <tr>
                    <td>Point:</td>
                    <td><input type="text" name="point" placeholder="e.g., 85" required></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="Add Result">
                    </td>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>