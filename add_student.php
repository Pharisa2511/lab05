<?php
require("connect_db.php");
echo "<center>";
echo "<h2>Add New Student</h2>";
echo "<form action=save_student.php method=post>";
echo "<table border=1 width=40%>";
echo "<tr><td>Student Code:</td><td><input type=text name=student_code required/></td></tr>";
echo "<tr><td>Student Name:</td><td><input type=text name=student_name required/></td></tr>";
echo "<tr><td>Gender:</td><td><select name=gender required><option value=''>Select Gender</option><option value='Male'>M</option><option value='Female'>F</option></select></td></tr>";
echo "<tr><td colspan=2><center><input type=submit value=Add Student /></center></td></tr>";
echo "</table>";
echo "</form>";
echo "<br><a href=student_list.php>Back to Student List</a>";
echo "</center>";
?>